<!doctype html>
<html>
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta content="width=device-width,initial-scale=1" name="viewport">
	<meta name="keywords" content="">
	<meta name="description" content="Ramom School Management System">
	<meta name="author" content="RamomCoder">
	<title><?php echo translate('password_restoration');?></title>
	<link rel="shortcut icon" href="<?php echo base_url('assets/images/favicon.png');?>">

    <!-- Web Fonts  -->
	<link href="<?php echo is_secure('fonts.googleapis.com/css?family=Signika:300,400,600,700');?>" rel="stylesheet"> 
	<link rel="stylesheet" href="<?php echo base_url('assets/vendor/bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/vendor/font-awesome/css/all.min.css'); ?>">
	<script src="<?php echo base_url('assets/vendor/jquery/jquery.js');?>"></script>
	
	<!-- sweetalert js/css -->
	<link rel="stylesheet" href="<?php echo base_url('assets/vendor/sweetalert/sweetalert-custom.css');?>">
	<script src="<?php echo base_url('assets/vendor/sweetalert/sweetalert.min.js');?>"></script>
	<!-- login page style css -->
	<link rel="stylesheet" href="<?php echo base_url('assets/login_page/css/style.css');?>">
	<script type="text/javascript">
		var base_url = '<?php echo base_url() ?>';
	</script>
</head>
	<body>
        <div class="auth-main">
            <div class="container">
                <div class="slideIn">
                    <!-- image and information -->
                    <div class="col-lg-4 col-lg-offset-1 col-md-4 col-md-offset-1 col-sm-12 col-xs-12 no-padding fitxt-center">
                        <div class="image-area">
                        <div class="content">
                            <div class="image-hader">
                                <h2><?php echo translate('welcome_to');?></h2>
                            </div>
                            <div class="center img-hol-p">
                                <img src="<?=$this->application_model->getBranchImage($branch_id, 'logo')?>" height="60" alt="RamomCoder School">
                            </div>
                            <div class="address">
                                <p><?php echo $global_config['address'];?></p>
                            </div>          
                            <div class="f-social-links center">
                                <a href="<?php echo $global_config['facebook_url'];?>" target="_blank">
                                    <span class="fab fa-facebook-f"></span>
                                </a>
                                <a href="<?php echo $global_config['twitter_url'];?>" target="_blank">
                                    <span class="fab fa-twitter"></span>
                                </a>
                                <a href="<?php echo $global_config['linkedin_url'];?>" target="_blank">
                                    <span class="fab fa-linkedin-in"></span>
                                </a>
                                <a href="<?php echo $global_config['youtube_url'];?>" target="_blank">
                                    <span class="fab fa-youtube"></span>
                                </a>
                            </div>
                        </div>
                        </div>
                    </div>

                    <!-- Login -->
                    <div class="col-lg-6 col-lg-offset-right-1 col-md-6 col-md-offset-right-1 col-sm-12 col-xs-12 no-padding">
                        <div class="sign-area">
                            <div class="sign-hader pt-md">
                                <img src="<?=$this->application_model->getBranchImage($branch_id, 'logo')?>" height="54" alt="" >
                                <h2><?=$global_config['institute_name']?></h2>
                            </div>
                                <?php 
                                    if($this->session->flashdata('reset_res')){
                                        if($this->session->flashdata('reset_res') == 'code_sent'){
                                            echo '<div class="alert-msg">A verification code was sent to your email.</div>';
                                        }elseif($this->session->flashdata('reset_res') == 'invalid_email'){
                                            echo '<div class="alert-msg danger">We could not find an account with that email.</div>';
                                        }elseif($this->session->flashdata('reset_res') == 'mail_failed'){
                                            echo '<div class="alert-msg danger">The verification email could not be sent. Please check the SMTP email settings.</div>';
                                        }elseif($this->session->flashdata('reset_res') == 'invalid_code'){
                                            echo '<div class="alert-msg danger">The verification code is invalid or expired.</div>';
                                        }
                                    }
                                ?>
                                <div class="forgot-header">
                                    <h4><i class="fas fa-fingerprint"></i> <?php echo translate('password_restoration');?></h4>
                                    Enter your email and you will receive reset instructions
                                </div>
                                <?php if (empty($reset_email)): ?>
                                <?php echo form_open($this->uri->uri_string()); ?>
                                <input type="hidden" name="step" value="email">
                                <div class="form-group <?php if (form_error('email')) echo 'has-error'; ?>">
                                    <div class="input-group input-group-icon">
                                        <span class="input-group-addon">
                                            <span class="icon">
                                                <i class="fas fa-unlock-alt"></i>
                                            </span>
                                        </span>
                                        <input type="email" class="form-control" name="email" value="<?=set_value('email')?>" autocomplete="off" placeholder="Email" />
                                    </div>
                                    <span class="error"><?php echo form_error('email'); ?></span>
                                </div>

                                <div class="form-group">
                                    <button type="submit" id="btn_submit" class="btn btn-block ladda-button btn-round">
                                        <i class="far fa-paper-plane"></i> <?php echo translate('forgot');?>
                                    </button>
                                </div>
                                <?php echo form_close();?>
                                <?php elseif (empty($reset_verified)): ?>
                                <?php echo form_open($this->uri->uri_string()); ?>
                                <input type="hidden" name="step" value="code">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required placeholder="6-digit verification code" />
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-block btn-round"><i class="fas fa-check"></i> Verify Code</button>
                                </div>
                                <?php echo form_close();?>
                                <?php else: ?>
                                <?php echo form_open($this->uri->uri_string()); ?>
                                <input type="hidden" name="step" value="password">
                                <div class="form-group <?php if (form_error('password')) echo 'has-error'; ?>">
                                    <input type="password" class="form-control" name="password" required placeholder="New Password" />
                                    <span class="error"><?php echo form_error('password'); ?></span>
                                </div>
                                <div class="form-group <?php if (form_error('c_password')) echo 'has-error'; ?>">
                                    <input type="password" class="form-control" name="c_password" required placeholder="Confirm New Password" />
                                    <span class="error"><?php echo form_error('c_password'); ?></span>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-block btn-round"><i class="fas fa-key"></i> Reset Password</button>
                                </div>
                                <?php echo form_close();?>
                                <?php endif; ?>
                                <div class="text-center">
                                    <a href="<?php echo base_url('authentication/index') . $this->authentication_model->getSegment(3); ?>"><i class="fas fa-long-arrow-alt-left"></i> <?php echo translate('back_to_login');?></a>
                                </div>
                                <div class="sign-footer">
                                    <p><?php echo $global_config['footer_text'];?></p>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

		<script src="<?php echo base_url('assets/vendor/bootstrap/js/bootstrap.js');?>"></script>
		<script src="<?php echo base_url('assets/vendor/jquery-placeholder/jquery-placeholder.js');?>"></script>
		<!-- backstretch js -->
		<script src="<?php echo base_url('assets/login_page/js/jquery.backstretch.min.js');?>"></script>
		<script src="<?php echo base_url('assets/login_page/js/custom.js');?>"></script>
	</body>
</html>