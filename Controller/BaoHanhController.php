<?php

require_once __DIR__ . '/../Model/Warranty.php';

class BaoHanhController
{
    private $warrantyModel;

    public function __construct()
    {
        $this->warrantyModel = new Warranty();
    }

    public function checkBaoHanh($productId, $orderId)
    {
        try
        {
            return $this->warrantyModel->getWarranty($orderId, $productId);
        }
        catch (mysqli_sql_exception $e)
        {
            error_log($e->getMessage());
            return false;
        }
    }
}
