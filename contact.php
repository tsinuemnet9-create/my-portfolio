<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strip_tags(trim($_SERVER["POST"]["name"]));
    $email = filter_var(trim($_SERVER["POST"]["email"]), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_SERVER["POST"]["subject"]));
    $message = trim($_SERVER["POST"]["message"]);

    // ኢሜይሉ የሚላክበት አድራሻ
    $recipient = "tsinuemnet9@gmail.com";

    // የኢሜይሉ ርዕስ
    $email_subject = "New Contact from: $name - $subject";

    // የኢሜይሉ ይዘት
    $email_content = "Name: $name\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Message:\n$message\n";

    // የኢሜይል ራስጌ
    $email_headers = "From: $name <$email>";

    // ኢሜይሉን መላክ
    if (mail($recipient, $email_subject, $email_content, $email_headers)) {
        echo "መልዕክትዎ በሰላም ደርሷል። እናመሰግናለን!";
    } else {
        echo "ይቅርታ፣ መልዕክቱን መላክ አልተቻለም። እባክዎ ድጋሚ ይሞክሩ።";
    }
} else {
    echo "ያልተፈቀደ ሙከራ!";
}
?>
