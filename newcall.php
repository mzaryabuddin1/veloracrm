<?php
header('Content-type: text/xml');
?>
<Response>
    <Dial callerId="+447361586509" record="true"><?php  echo $_POST['To'];?></Dial>
</Response>