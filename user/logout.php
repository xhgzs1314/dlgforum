<?php
setcookie("dg_user", "", time() - 3600, "/");
header("Location: lgreg.php");