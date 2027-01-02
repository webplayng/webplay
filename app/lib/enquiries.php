<?php
declare(strict_types=1);

/** Everything a visitor can ask about, as value => label. */
function interests(array $plans): array
{
    $list = ['domain' => 'A domain name'];
    foreach ($plans as $p) {
        $list[$p['slug']] = $p['name'] . ' hosting, ' . naira((int) $p['price_naira']) . ' a year';
    }
    return $list + [
        'transfer'  => 'Moving a domain to Webplay',
        'vps'       => 'VPS',
        'dedicated' => 'Dedicated server',
        'reseller'  => 'Reseller hosting',
        'esim'      => 'eSIM',
        'vpn'       => 'VPN',
        'email'     => 'Email for my business',
        'design'    => 'A new website',
        'software'  => 'Business management software',
        'marketing' => 'Marketing',
        'account'   => 'Help with my account',
        'abuse'     => 'Report abuse',
        'other'     => 'Something else',
    ];
}

/** Checks and saves the contact form. Returns a list of problems, empty when it was saved. */
function save_enquiry(array $post, array $interests): array
{
    $field = fn(string $key): string => is_string($post[$key] ?? null) ? trim($post[$key]) : '';
    if (!hash_equals(csrf_token(), $field('csrf'))) {
        return ['form' => 'This page was open for a long time. Please send the form again.'];
    }
    // Hidden field that people never see but spam robots fill in.
    if ($field('website') !== '') {
        return [];
    }

    $errors = [];
    if ($field('name') === '' || mb_strlen($field('name')) > 100) {
        $errors['name'] = 'Enter your name.';
    }
    if (!filter_var($field('email'), FILTER_VALIDATE_EMAIL) || strlen($field('email')) > 190) {
        $errors['email'] = 'Enter an email address we can reply to.';
    }
    if (strlen($field('phone')) > 40) {
        $errors['phone'] = 'That phone number is too long.';
    }
    if (strlen($field('domain')) > 253) {
        $errors['domain'] = 'That domain name is too long.';
    }
    if (!isset($interests[$field('interest')])) {
        $errors['interest'] = 'Choose what you need.';
    }
    if (mb_strlen($field('message')) > 3000) {
        $errors['message'] = 'Keep your message under 3,000 characters.';
    }
    if ($errors) {
        return $errors;
    }
    if (!within_limit('enquiry', 5, 60)) {
        return ['form' => 'You have sent several messages already. Please call us on ' . COMPANY['sales'] . '.'];
    }

    query('INSERT INTO enquiries (name, email, phone, interest, domain, message) VALUES (?,?,?,?,?,?)', [
        $field('name'), $field('email'), $field('phone'), $field('interest'), $field('domain'), $field('message'),
    ]);

    $to = $GLOBALS['config']['notify_email'] ?? '';
    if ($to !== '') {
        $body = "Name: {$field('name')}\nEmail: {$field('email')}\nPhone: {$field('phone')}\n"
            . "Needs: {$interests[$field('interest')]}\nDomain: {$field('domain')}\n\n{$field('message')}\n";
        // The address passed validation above, so it cannot add extra mail headers.
        @mail($to, 'New website enquiry', $body, [
            'Reply-To'     => $field('email'),
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }
    return [];
}

/** Adds someone to the newsletter list. Returns a problem to show, or '' when it worked. */
function save_subscriber(array $post): string
{
    $field = fn(string $key): string => is_string($post[$key] ?? null) ? trim($post[$key]) : '';
    if (!hash_equals(csrf_token(), $field('csrf'))) {
        return 'This page was open for a long time. Reload it and try again.';
    }
    if ($field('website') !== '') {
        return '';
    }
    if (!filter_var($field('email'), FILTER_VALIDATE_EMAIL) || strlen($field('email')) > 190) {
        return 'Enter a full email address, such as you@example.com.';
    }
    if (!within_limit('newsletter', 5, 60)) {
        return 'That was a lot of tries. Please wait an hour.';
    }
    // Someone already on the list gets the same answer, so nobody can test who has joined.
    query('INSERT IGNORE INTO subscribers (email) VALUES (?)', [strtolower($field('email'))]);
    return '';
}
