<?php

namespace Pbo\Marketplace;

require_once('./property.php');
require_once('./Payment.php');

use Pbo\Marketplace\produk;
use Pbo\Marketplace\payment;

class Jasa {

    use produk;

    public function payment(payment $payment) {

        return $payment->pay();

    }

}
