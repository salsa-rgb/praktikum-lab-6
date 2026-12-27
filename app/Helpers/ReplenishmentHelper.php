<?php

namespace App\Helpers;

class ReplenishmentHelper
{
    /**
     * Calculate Reorder Point (ROP)
     * ROP = (Average Daily Sales x Lead Time) + Safety Stock
     */
    public static function calculateROP($avgDailySales, $leadTime, $safetyStock): float
    {
        return ($avgDailySales * $leadTime) + $safetyStock;
    }

    /**
     * Calculate Economic Order Quantity (EOQ)
     * EOQ = sqrt((2 x Demand x OrderCost) / HoldingCost)
     */
    public static function calculateEOQ($annualDemand, $orderCost, $holdingCost): float
    {
        if ($holdingCost <= 0) return 0;
        return sqrt((2 * $annualDemand * $orderCost) / $holdingCost);
    }

    /**
     * Determine if product needs restocking
     */
    public static function needsRestock($currentStock, $rop): bool
    {
        return $currentStock <= $rop;
    }
}