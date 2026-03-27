<?php

function displayError($errorName)
{
    if (isset($_SESSION['errors'][$errorName])) { ?>
        <p style="color:red"><?= $_SESSION['errors'][$errorName] ?></p>
        <?php
    }
}


?>