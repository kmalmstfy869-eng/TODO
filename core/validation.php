<?php
function validaterequired($data)
{
    foreach ($data as $key => $value) {
        if (empty($value)) {
            return "$key is required";
        }
    }
    return false;
}



?>