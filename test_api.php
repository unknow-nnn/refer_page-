<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
\['REQUEST_METHOD'] = 'POST';
\['REMOTE_ADDR'] = '127.0.0.1';
require 'api/submit_referral.php';

