<?php
$_SERVER["REQUEST_METHOD"] = "POST";
// Mock input via file if possible, or override json_decode line?
// Better: override file_get_contents wrapper? No.
// Just write to php://stdin and let php read it.
// The script reads php://input. CLI can cat to it.
require "api/submit_referral.php";

