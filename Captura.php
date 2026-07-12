<?php
function getDistrito() {
    return isset($_POST['selDistrito']) ? $_POST['selDistrito'] : '';
}
?>