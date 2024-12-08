<?php

//Reset auth cookie
setcookie("auth_token","",time() - 3600,"/");
echo "Redirecting...";
echo "<script>location.href = 'login.php';</script>";

?>