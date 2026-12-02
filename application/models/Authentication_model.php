<?php if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Authentication_model extends MY_Model
{

    // checking login credential
    public function login_credential($username, $password)
    {
        $this->db->select('*');
        $this->db->from('login_credential');
        $this->db->where('username', $username);
        $this->db->limit(1);
        $query = $this->db->get();
        if ($query->num_rows() == 1) {
            $verify_password = $this->app_lib->verify_password($password, $query->row()->password);
            if ($verify_password) {
                return $query->row();
            }
        }
        return false;
    }

    // password forgotten
    public function lose_password($username)
    {
        if (!empty($username)) {
            $this->db->select('*');
            $this->db->from('login_credential');
            $this->db->where('username', $username);
            $this->db->limit(1);
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $login_credential = $query->row();
                $getUser = $this->application_model->getUserNameByRoleID($login_credential->role, $login_credential->user_id);
                $key = hash('sha512', $login_credential->role . $login_credential->username . app_generate_hash());
                $query = $this->db->get_where('reset_password', array('login_credential_id' => $login_credential->id));
                if ($query->num_rows() > 0) {
                    $this->db->where('login_credential_id', $login_credential->id);
                    $this->db->delete('reset_password');
                }
                $arrayReset = array(
                    'key' => $key,
                    'login_credential_id' => $login_credential->id,
                    'username' => $login_credential->username,
                );
                $this->db->insert('reset_password', $arrayReset);
                // send email for forgot password
                $this->load->model('email_model');
                $arrayData = array(
                    'role' => $login_credential->role,
                    'branch_id' => $getUser['branch_id'],
                    'username' => $login_credential->username,
                    'name' => $getUser['name'],
                    'reset_url' => base_url('authentication/pwreset?key=' . $key),
                    'email' => $getUser['email'],
                );
                $this->email_model->sentForgotPassword($arrayData);
                return true;
            }
        }
        return false;
    }

    public function send_password_code($email)
    {
        $email = strtolower(trim($email));
        if (empty($email)) {
            return false;
        }

        $loginCredential = $this->db->where('username', $email)->limit(1)->get('login_credential')->row();
        if (empty($loginCredential)) {
            $credentials = $this->db->where('active', 1)->get('login_credential')->result();
            foreach ($credentials as $credential) {
                $candidate = $this->application_model->getUserNameByRoleID($credential->role, $credential->user_id);
                if (!empty($candidate['email']) && strtolower($candidate['email']) === $email) {
                    $loginCredential = $credential;
                    break;
                }
            }
        }
        if (empty($loginCredential)) {
            return false;
        }

        $user = $this->application_model->getUserNameByRoleID($loginCredential->role, $loginCredential->user_id);
        if (empty($user['email'])) {
            return false;
        }

        $code = (string) random_int(100000, 999999);
        $expires = time() + 600;
        $secret = config_item('encryption_key');
        $digest = hash_hmac('sha256', $code, $secret);
        $resetKey = $expires . ':' . $digest;

        $this->db->where('login_credential_id', $loginCredential->id)->delete('reset_password');
        $this->db->insert('reset_password', array(
            'key' => $resetKey,
            'login_credential_id' => $loginCredential->id,
            'username' => $email,
        ));

        $this->load->model('email_model');
        $sent = $this->email_model->sendEmail(array(
            'branch_id' => $user['branch_id'],
            'recipient' => $user['email'],
            'subject' => 'Password verification code',
            'message' => 'Your password verification code is ' . $code . '. It expires in 10 minutes.',
        ));
        if (!$sent) {
            $this->db->where('login_credential_id', $loginCredential->id)->delete('reset_password');
            return 'mail_failed';
        }
        return true;
    }

    public function verify_password_code($email, $code)
    {
        $email = strtolower(trim($email));
        $reset = $this->db->where('username', $email)->limit(1)->get('reset_password')->row();
        if (empty($reset) || !preg_match('/^([0-9]+):([a-f0-9]{64})$/', $reset->key, $parts)) {
            return false;
        }

        if ((int) $parts[1] < time() || !preg_match('/^[0-9]{6}$/', $code)) {
            return false;
        }

        $digest = hash_hmac('sha256', $code, config_item('encryption_key'));
        if (!hash_equals($parts[2], $digest)) {
            return false;
        }

        return true;
    }

    public function reset_password_with_code($email, $password)
    {
        if (!$this->verify_password_code($email, $this->session->userdata('password_reset_code'))) {
            return false;
        }

        $reset = $this->db->where('username', strtolower(trim($email)))->limit(1)->get('reset_password')->row();
        if (empty($reset)) {
            return false;
        }

        $this->db->where('id', $reset->login_credential_id)->update('login_credential', array(
            'password' => $this->app_lib->pass_hashed($password),
        ));
        $this->db->where('login_credential_id', $reset->login_credential_id)->delete('reset_password');
        return true;
    }

    public function urlaliasToBranch($url_alias)
    {
        $saasExisting = $this->app_lib->isExistingAddon('saas');
        if ($saasExisting && $this->db->table_exists("custom_domain")) {
            $getDomain = $this->getCurrentDomain();
            if(!empty($getDomain)) {
                return $getDomain->school_id;
            }
        }

        $get = $this->db->select('branch_id')
            ->where('url_alias', $url_alias)
            ->get('front_cms_setting')
            ->row_array();
        if (empty($url_alias) || empty($get)) {
            return null;
        } else {
            return $get['branch_id'];
        }
    }

    public function getSegment($id = '')
    {
        $segment = $this->uri->segment($id);
        if (empty($segment)) {
            return '';
        } else {
            return '/' . $segment;
        }
    }

    public function getCurrentDomain()
    {
        $url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        $url = rtrim($url, '/');
        $domain =  parse_url($url, PHP_URL_HOST);
        $getDomain = $this->db->select('school_id')->get_where('custom_domain', array('status' => 1, 'url' => $domain))->row();
        return $getDomain;
    }
}
