<?php

// app/Enums/WalletDepositMethod.php
namespace App\Enums;

enum WalletDepositMethod: string
{
    case Cash = 'cash';
    case Instapay = 'instapay';
    case VodafoneCash = 'vodafone_cash';
    case BankTransfer = 'bank_transfer';
    case Other = 'other';

    public function label(): string
    {
        return __('dashboard.reports.wallet.methods.' . $this->value);
    }
}