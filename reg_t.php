<?php
declare(strict_types=1);
// Public teacher self-registration is disabled. It allowed unverified users to
// create teacher accounts and claim arbitrary subject codes.
http_response_code(403);
header('Content-Type: text/plain; charset=utf-8');
exit('Teacher accounts must be created and assigned to subjects by an administrator.');
