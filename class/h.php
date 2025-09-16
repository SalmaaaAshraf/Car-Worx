if ($payment_method == 'Credit Card' && strlen($card_number) == 16 && $amount <= 1000 && rand(1, 10) <= 8) {
    $status = 'Success';
} elseif ($amount > 1000 || substr($card_number, -1) == '0') {
    $status = 'Failed';
} else {
    $status = 'Pending';
}
