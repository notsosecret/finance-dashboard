<?php

namespace App\Model;

enum AssetTypeEnum: string
{
    case STOCKS = 'stocks';
    case BONDS = 'bonds';
    case CASH = 'cash';
    case COMMODITIES = 'commodities';
}
