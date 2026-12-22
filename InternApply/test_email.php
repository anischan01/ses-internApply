<?php

require 'mail_config.php';

$to = 'anisizti01@gmail.com';

$subject = 'Ujian E-mel InternApply';

$message = '
<h2>Ujian Berjaya!</h2>
<p>Gmail InternApply berjaya disambungkan.</p>
<p>Sistem penghantaran e-mel berfungsi dengan baik.</p>
';

if (sendEmail($to, $subject, $message)) {

    echo "Email berjaya dihantar!";

} else {

    echo "Email gagal dihantar. Sila semak config.";
}

?>