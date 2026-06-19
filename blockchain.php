<?php
function generateHash($data, $previous_hash) {
    return hash('sha256', $data . $previous_hash);
}
?>