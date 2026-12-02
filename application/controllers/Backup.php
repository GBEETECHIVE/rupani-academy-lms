<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @package : Ramom school management system
 * @version : 5.0
 * @developed by : RamomCoder
 * @support : ramomcoder@yahoo.com
 * @author url : http://codecanyon.net/user/RamomCoder
 * @filename : Backup.php
 * @copyright : Reserved RamomCoder Team
 */

class Backup extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('download');
    }

    public function index()
    {
        if (!get_permission('backup', 'is_view')) {
            access_denied();
        }
        $this->data['sub_page'] = 'database_backup/index';
        $this->data['main_menu'] = 'settings';
        $this->data['title'] = translate('database_backup');
        $this->data['headerelements'] = array(
            'css' => array(
                'vendor/dropify/css/dropify.min.css',
            ),
            'js' => array(
                'vendor/dropify/js/dropify.min.js',
            ),
        );
        $this->load->view('layout/index', $this->data);
    }

    /* create database backup */
    public function create()
    {
        if (!get_permission('backup', 'is_add')) {
            access_denied();
        }
        $temporarySql = null;
        $temporaryArchive = null;

        try {
            if ($this->db->dbdriver !== 'mysqli' || !($this->db->conn_id instanceof mysqli)) {
                throw new RuntimeException('Database backups require the MySQLi driver.');
            }
            if (!class_exists('ZipArchive')) {
                throw new RuntimeException('The PHP ZIP extension is required to create database backups.');
            }

            $backupDirectory = FCPATH . 'uploads/db_temp/';
            $backupName = 'DB-backup_' . date('Y-m-d_H-i-s') . '_' . substr(uniqid(), -6);
            $temporarySql = tempnam($backupDirectory, 'db-backup-');
            $temporaryArchive = tempnam($backupDirectory, 'db-archive-');
            if ($temporarySql === false || $temporaryArchive === false) {
                throw new RuntimeException('Could not create temporary database backup files.');
            }

            $sqlFile = fopen($temporarySql, 'wb');
            if ($sqlFile === false) {
                throw new RuntimeException('Could not open the temporary SQL backup file.');
            }

            try {
                $this->writeBackupLine($sqlFile, "SET FOREIGN_KEY_CHECKS=0;\n");
                $tables = array();
                $views = array();
                $tableQuery = $this->db->query('SHOW FULL TABLES');
                if ($tableQuery === false) {
                    throw new RuntimeException('Could not list database tables.');
                }

                foreach ($tableQuery->result_array() as $row) {
                    $values = array_values($row);
                    if (isset($values[1]) && strtoupper($values[1]) === 'VIEW') {
                        $views[] = $values[0];
                    } else {
                        $tables[] = $values[0];
                    }
                }

                foreach ($views as $view) {
                    $quotedView = $this->quoteBackupIdentifier($view);
                    $this->writeBackupLine($sqlFile, 'DROP VIEW IF EXISTS ' . $quotedView . ";\n");
                }

                foreach ($tables as $table) {
                    $quotedTable = $this->quoteBackupIdentifier($table);
                    $this->writeBackupLine($sqlFile, '# TABLE STRUCTURE FOR: ' . $table . "\n");
                    $this->writeBackupLine($sqlFile, 'DROP TABLE IF EXISTS ' . $quotedTable . ";\n");

                    $schemaQuery = $this->db->query('SHOW CREATE TABLE ' . $quotedTable);
                    if ($schemaQuery === false) {
                        throw new RuntimeException('Could not read the structure of table ' . $table . '.');
                    }
                    $schema = array_values($schemaQuery->row_array());
                    if (!isset($schema[1])) {
                        throw new RuntimeException('Could not read the structure of table ' . $table . '.');
                    }
                    $this->writeBackupLine($sqlFile, $schema[1] . ";\n\n");

                    $result = $this->db->conn_id->query(
                        'SELECT * FROM ' . $quotedTable,
                        MYSQLI_USE_RESULT
                    );
                    if ($result === false) {
                        throw new RuntimeException('Could not read the data from table ' . $table . '.');
                    }

                    try {
                        $fields = $result->fetch_fields();
                        $quotedFields = array();
                        foreach ($fields as $field) {
                            $quotedFields[] = $this->quoteBackupIdentifier($field->name);
                        }
                        $fieldList = implode(', ', $quotedFields);

                        while ($row = $result->fetch_row()) {
                            $values = array();
                            foreach ($row as $value) {
                                $values[] = $value === null ? 'NULL' : $this->db->escape($value);
                            }
                            $this->writeBackupLine(
                                $sqlFile,
                                'INSERT INTO ' . $quotedTable . ' (' . $fieldList . ') VALUES (' . implode(', ', $values) . ");\n"
                            );
                        }
                    } finally {
                        $result->free();
                    }
                    $this->writeBackupLine($sqlFile, "\n");
                }

                foreach ($views as $view) {
                    $quotedView = $this->quoteBackupIdentifier($view);
                    $schemaQuery = $this->db->query('SHOW CREATE VIEW ' . $quotedView);
                    if ($schemaQuery === false) {
                        throw new RuntimeException('Could not read the definition of view ' . $view . '.');
                    }
                    $schema = array_values($schemaQuery->row_array());
                    if (!isset($schema[1])) {
                        throw new RuntimeException('Could not read the definition of view ' . $view . '.');
                    }
                    $this->writeBackupLine($sqlFile, $schema[1] . ";\n\n");
                }

                $this->writeBackupLine($sqlFile, "SET FOREIGN_KEY_CHECKS=1;\n");
            } finally {
                fclose($sqlFile);
            }

            $archive = new ZipArchive();
            if ($archive->open($temporaryArchive, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Could not create the database backup archive.');
            }
            $fileAdded = $archive->addFile($temporarySql, $backupName . '.sql');
            $archiveClosed = $archive->close();
            if (!$fileAdded || !$archiveClosed) {
                throw new RuntimeException('Could not write the database backup archive.');
            }

            $backupPath = FCPATH . 'uploads/db_backup/' . $backupName . '.zip';
            if (!rename($temporaryArchive, $backupPath)) {
                throw new RuntimeException('Could not save the database backup archive.');
            }

            set_alert('success', translate('database_backup_completed'));
        } catch (Exception $e) {
            log_message('error', 'Database backup failed: ' . $e->getMessage());
            set_alert('error', translate('database_backup_failed') . ' ' . $e->getMessage());
        } finally {
            if (is_string($temporarySql) && file_exists($temporarySql)) {
                unlink($temporarySql);
            }
            if (is_string($temporaryArchive) && file_exists($temporaryArchive)) {
                unlink($temporaryArchive);
            }
        }
        redirect(base_url('backup'));
    }

    private function quoteBackupIdentifier($identifier)
    {
        return '`' . str_replace('`', '``', $identifier) . '`';
    }

    private function writeBackupLine($file, $line)
    {
        $length = strlen($line);
        $written = 0;
        while ($written < $length) {
            $result = fwrite($file, substr($line, $written));
            if ($result === false || $result === 0) {
                throw new RuntimeException('Could not write the database backup SQL file.');
            }
            $written += $result;
        }
    }

    public function download()
    {
        $file = urldecode($this->input->get('file'));
        if(preg_match('/^[^.][-a-z0-9_.]+[a-z]$/i', $file)) {
            $this->data = file_get_contents('./uploads/db_backup/' . $file);
            force_download($file, $this->data);
        }
        redirect(base_url('backup'));
    }

    public function delete_file($file)
    {
        if (!get_permission('backup', 'is_delete')) {
            access_denied();
        }
        unlink('./uploads/db_backup/' . $file);
    }

    public function restore_file()
    {
        if (!get_permission('backup_restore', 'is_add')) {
            ajax_access_denied();
        }
		if (isset($_FILES["uploaded_file"]) && empty($_FILES['uploaded_file']['name'])) {
			$this->form_validation->set_rules('uploaded_file', translate('file_upload'), 'required');
		} else {
			$this->form_validation->set_rules('uploaded_file', translate('file_upload'), 'trim');
		}
        if ($this->form_validation->run() == true) {
            $this->load->helper('unzip');
            $config['upload_path'] = './uploads/db_temp/';
            $config['allowed_types'] = 'zip';
            $config['overwrite'] = true;
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('uploaded_file')) {
                $error = $this->upload->display_errors('', ' ');
                set_alert('error', $error);
                redirect(base_url('backup'));
            } else {
                $data = array('upload_data' => $this->upload->data());
                $backup = "uploads/db_temp/" . $data['upload_data']['file_name'];

            }
            if (!unzip($backup, "uploads/db_temp/", true, true)) {
                set_alert('error', "Backup Restore Error");
                redirect(base_url('backup'));
            } else {
                $this->load->dbforge();
                $backup = str_replace('.zip', '', $backup);
                $file_content = file_get_contents($backup . ".sql");
                $this->db->query('USE ' . $this->db->database . ';');
                foreach (explode(";\n", $file_content) as $sql) {
                    $sql = trim($sql);
                    if ($sql) {
                        $this->db->query($sql);
                    }
                }
                set_alert('success', "Backup Restore Successfully");
            }
            unlink($backup . '.sql');
            unlink($backup . '.zip');
            $array  = array('status' => 'success',);
        } else {
            $error = $this->form_validation->error_array();
            $array = array('status' => 'fail', 'error' => $error);
        }
        echo json_encode($array);
    }
}
