<?php
header('Content-Type: application/json');

// ───────── CONFIGURE THESE ─────────
const TO_MEMBERSHIP = 'education@theibpnigeria.org'; // all applications go here
const TO_DIPLOMA    = 'education@theibpnigeria.org';  // same inbox for diploma applications
const FROM_EMAIL    = 'noreply@theibpnigeria.org';    // must be an address on your own domain (SPF/DKIM)
const MAX_BYTES     = 5 * 1024 * 1024;
// ───────────────────────────────────

function out($ok, $extra = []) { echo json_encode(['success' => $ok] + $extra); exit; }
function clean($v)  { return htmlspecialchars(strip_tags(trim((string)$v)), ENT_QUOTES, 'UTF-8'); }
function line($v)   { return preg_replace('/[\r\n]+/', ' ', $v); } // header-injection guard

if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(false, ['message' => 'Invalid request method.']);
if (!empty($_POST['website'])) out(true, ['ref' => 'IBP-' . date('Y') . '-OK']); // honeypot: pretend success to bots

$f = [];
foreach (['membership','diploma','firstName','otherNames','phone','company','jobTitle','address','city','state','postcode','country',
          'roleCategory','yearsPractice','workDescription','heardFrom'] as $k) $f[$k] = clean($_POST[$k] ?? '');

$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$email2 = trim($_POST['emailConfirm'] ?? '');
$validMem = ['Fellow (FIBP)','Full Member (MIBP)','Associate (AIBP)','Graduate (GIBP)','Corporate','Executive Conversion Programme (Diploma + MIBP)'];

if (!$f['firstName'] || !$f['otherNames'] || !$email || !$f['phone'] || !$f['address'] || !$f['city'] || !$f['state']
    || !$f['country'] || !$f['roleCategory'] || !$f['yearsPractice'] || !$f['workDescription'] || !$f['heardFrom'])
    out(false, ['message' => 'Please complete all required fields.']);
if (strcasecmp($email, $email2) !== 0)        out(false, ['message' => 'Email addresses do not match.']);
if (!in_array($_POST['membership'] ?? '', $validMem, true)) out(false, ['message' => 'Please select a membership category.']);

// Reference is generated on the server (never trusted from the browser)
$chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; $ref = '';
for ($i = 0; $i < 8; $i++) $ref .= $chars[random_int(0, strlen($chars) - 1)];
$ref = 'IBP-' . date('Y') . '-' . $ref;

// ───────── Uploads: size + extension + real MIME check ─────────
$dir = __DIR__ . '/uploads/ibp-applications/';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
    file_put_contents($dir . '.htaccess', "Require all denied\nDeny from all\n"); // keep files non-public
}
$rules = [
  'upload_photo'       => ['label' => 'Colour Passport Photo', 'ext' => ['jpg','jpeg','png'],
                           'mime' => ['image/jpeg','image/png']],
  'upload_cv'          => ['label' => 'Curriculum Vitae',      'ext' => ['pdf','doc','docx'],
                           'mime' => ['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/zip']],
  'upload_credentials' => ['label' => 'Credentials',           'ext' => ['pdf','doc','docx','jpg','jpeg','png'],
                           'mime' => ['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/zip','image/jpeg','image/png']],
];
$finfo = new finfo(FILEINFO_MIME_TYPE);
$uploads = [];
foreach ($rules as $key => $r) {
    $file = $_FILES[$key] ?? null;
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) out(false, ['message' => "{$r['label']} is missing or failed to upload."]);
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($file['size'] > MAX_BYTES)                 out(false, ['message' => "{$r['label']} exceeds 5MB."]);
    if (!in_array($ext, $r['ext'], true))          out(false, ['message' => "{$r['label']}: file type not allowed."]);
    if (!in_array($finfo->file($file['tmp_name']), $r['mime'], true)) out(false, ['message' => "{$r['label']}: file content does not match its type."]);
    $dest = $dir . $ref . '_' . $key . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dest)) out(false, ['message' => "Could not save {$r['label']}."]);
    $uploads[] = ['path' => $dest, 'name' => line($file['name']), 'label' => $r['label']];
}

// ───────── Mail body ─────────
$nl = "\r\n"; $sep = str_repeat('=', 60) . $nl; $sub = str_repeat('-', 60) . $nl;
$fullName = $f['firstName'] . ' ' . $f['otherNames'];
$body  = "INSTITUTE OF BUSINESS PSYCHOLOGY OF NIGERIA (IBP){$nl}APPLICATION SUBMISSION{$nl}{$sep}";
$body .= "Reference Number : {$ref}{$nl}Submitted On     : " . date('l, d F Y \a\t H:i T') . "{$nl}{$sep}{$nl}";
$body .= "[ 1 ] APPLICATION{$nl}{$sub}Membership : {$f['membership']}{$nl}Diploma    : " . ($f['diploma'] ?: 'Not applying') . "{$nl}{$nl}";
$body .= "[ 2 ] GENERAL INFORMATION{$nl}{$sub}";
$body .= "Name       : {$fullName}{$nl}Email      : {$email}{$nl}Phone      : {$f['phone']}{$nl}";
$body .= "Company    : " . ($f['company'] ?: 'N/A') . "{$nl}Job Title  : " . ($f['jobTitle'] ?: 'N/A') . "{$nl}";
$body .= "Address    : {$f['address']}, {$f['city']}, {$f['state']} " . ($f['postcode'] ?: '') . ", {$f['country']}{$nl}{$nl}";
$body .= "[ 3 ] PROFESSIONAL BACKGROUND{$nl}{$sub}";
$body .= "Current Role      : {$f['roleCategory']}{$nl}Years in Practice  : {$f['yearsPractice']}{$nl}Heard of IBP via   : {$f['heardFrom']}{$nl}";
$body .= "Work description  :{$nl}{$f['workDescription']}{$nl}{$nl}";
$body .= "[ 4 ] DOCUMENTS (attached){$nl}{$sub}";
foreach ($uploads as $u) $body .= str_pad($u['label'] . ' :', 28) . $u['name'] . $nl;
$body .= $nl . $sep . "Saved on server: uploads/ibp-applications/{$ref}_*{$nl}{$sep}";

// ───────── Send with attachments (plain mail(), no Composer needed) ─────────
function sendMime($to, $cc, $subject, $text, $replyTo, $files = []) {
    $b = 'IBP-' . bin2hex(random_bytes(8)); $e = "\r\n";
    $h  = 'From: IBP Application Portal <' . FROM_EMAIL . ">{$e}";
    if ($cc)      $h .= "Cc: {$cc}{$e}";
    if ($replyTo) $h .= "Reply-To: {$replyTo}{$e}";
    $h .= "MIME-Version: 1.0{$e}Content-Type: multipart/mixed; boundary=\"{$b}\"";
    $m  = "--{$b}{$e}Content-Type: text/plain; charset=UTF-8{$e}Content-Transfer-Encoding: 8bit{$e}{$e}{$text}{$e}";
    foreach ($files as $fl) {
        $mime = mime_content_type($fl['path']) ?: 'application/octet-stream';
        $n = str_replace('"', '', $fl['name']);
        $m .= "--{$b}{$e}Content-Type: {$mime}; name=\"{$n}\"{$e}Content-Transfer-Encoding: base64{$e}Content-Disposition: attachment; filename=\"{$n}\"{$e}{$e}"
            . chunk_split(base64_encode(file_get_contents($fl['path']))) . $e;
    }
    return mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $m . "--{$b}--", $h);
}

$to = $f['diploma'] ? TO_DIPLOMA : TO_MEMBERSHIP;
$cc = ($f['diploma'] && TO_MEMBERSHIP !== TO_DIPLOMA) ? TO_MEMBERSHIP : '';
$sent = sendMime($to, $cc, line("IBP Application | {$f['membership']} | {$fullName} [{$ref}]"), $body, $email, $uploads);

if ($sent) { // short acknowledgement to the applicant
    $ack = "Dear {$f['firstName']},{$nl}{$nl}Thank you for applying to the Institute of Business Psychology of Nigeria.{$nl}"
         . "Your reference number is {$ref}. " . ($f['membership'] === 'Executive Conversion Programme (Diploma + MIBP)'
             ? "Our Secretariat will review your application for the Executive Conversion Programme. No payment is required at this stage; if you meet the preliminary eligibility requirements, you will be invited to pay the application fee to reserve your place.{$nl}{$nl}"
             : "Our Secretariat will review your application and contact you with next steps, including payment details.{$nl}{$nl}")
         . "IBP Secretariat{$nl}07077157386 | 09094440777";
    sendMime($email, '', "IBP application received [{$ref}]", $ack, TO_MEMBERSHIP);
}

out($sent, $sent ? ['ref' => $ref] : ['message' => 'Your application was saved but the email could not be sent. Please call the IBP office and quote your details.']);
