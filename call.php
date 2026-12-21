<?php
// Set the content type to XML
header("Content-Type: text/xml");

// Create a new TwiML response
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>

<Response>
    <Dial>
        <Number><?php echo htmlspecialchars($_GET['recipient_phone_number']); ?></Number>
    </Dial>
</Response>
