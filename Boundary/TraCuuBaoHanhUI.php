<?php

require_once __DIR__ . '/../Controller/BaoHanhController.php';

class TraCuuBaoHanhUI
{
    private $baoHanhController;

    public function __construct()
    {
        $this->baoHanhController = new BaoHanhController();
    }


    public function traCuuBaoHanh($productId, $orderId)
    {
        return $this->baoHanhController->checkBaoHanh($productId, $orderId);
    }

}
