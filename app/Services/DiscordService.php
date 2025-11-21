<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Item;
use App\Models\Location;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Discord notification service for sending transaction information to Discord channels.
 */
class DiscordService
{
    /**
     * The Discord webhook URL for deposit transactions.
     */
    protected string $depoWebhookUrl;

    /**
     * The Discord webhook URL for withdrawal transactions.
     */
    protected string $withdrawWebhookUrl;

    /**
     * Color constants for Discord embeds
     */
    protected const COLOR_BLUE = 0x4e73df;    // Default for deposits and approvals
    protected const COLOR_YELLOW = 0xffc107;  // Default for withdrawals
    protected const COLOR_RED = 0xFF0000;     // For STRIKE transactions and rejections
    protected const COLOR_GREY = 0x999999;    // For pending transactions

    /**
     * Emoji indicators for Discord messages
     */
    protected const EMOJI = [
        'DEPOSIT' => '📥',
        'WITHDRAW' => '📤',
        'STRIKE' => '⚠️',
        'APPROVED' => '✅',
        'REJECTED' => '❌',
        'PENDING' => '⌛',
        'REFERENCE' => '🔢',
        'ITEMS' => '📦',
        'LOCATION' => '📍',
        'OFFICER' => '👤',
        'ADMIN' => '👮',
        'DATE' => '📅',
        'TIME' => '⏰',
        'SUSPECT' => '👤',
        'CASE' => '📋',
        'EVIDENCE' => '🗂️',
        'EVIDENCE_PHOTO' => '🔍',
        'TRANSACTION_TYPE' => '🔄',
    ];

    /**
     * Create a new Discord service instance.
     */
    public function __construct()
    {   
        
        $this->depoWebhookUrl = config('services.discord.depo_url') ?? '';
        
        $this->withdrawWebhookUrl = config('services.discord.withdraw_webhook_url') ?? '';
    }

    /**
     * Send a Discord notification for a transaction.
     * This is the main method that should be used for transaction notifications.
     */
    public function sendFromTransaction(Transaction $transaction): bool
    {
        try {
            // Skip if already notified
            if ($this->hasBeenNotified($transaction)) {
                return true;
            }
            
            // Load required data
            $this->ensureRelationshipsLoaded($transaction);
            
            if (!$transaction->transactionType) {
                Log::warning('Transaction has no type, cannot send notification', ['transaction_id' => $transaction->id]);
                return false;
            }
            
            // Get basic transaction information
            $transactionType = strtolower($transaction->transactionType->name);
            $location = $this->getTransactionLocation($transaction);
            
            if (empty($location)) {
                Log::warning('Transaction has no location, cannot send notification', ['transaction_id' => $transaction->id]);
                return false;
            }

            // Get user information
            $userFullName = $this->formatUserName($transaction->createdBy);
            $approverName = $this->getApproverName($transaction);
            
            // Get additional data
            $extraData = $this->parseTransactionNotes($transaction->notes);
            
            // Determine webhook URL
            $webhookUrl = $this->getWebhookUrl($transactionType);
            if (empty($webhookUrl)) {
                Log::warning('No webhook URL for transaction type', ['type' => $transactionType]);
                return false;
            }
            
            // Create and send notification
            $embeds = $this->createTransactionEmbeds(
                $transaction, 
                $location, 
                $userFullName, 
                $approverName, 
                $extraData
            );
            
            $success = $this->sendDiscordWebhook($webhookUrl, $embeds, $transaction->id);
            
            // Mark as notified if successful
            if ($success) {
                $this->markAsNotified($transaction);
            }
            
            return $success;
        } catch (\Throwable $e) {
            Log::error('Failed to send transaction notification', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }

    /**
     * Send a notification when a transaction is approved or rejected.
     */
    public function sendTransactionApprovalWebhook(Transaction $transaction, string $action, User $admin): bool
    {
        try {
            // Skip if already notified
            if ($this->hasBeenNotified($transaction)) {
                return true;
            }
            
            // Load required data
            $this->ensureRelationshipsLoaded($transaction);

            // Get basic transaction information
            $webhookUrl = $this->getWebhookUrl($transaction->isDeposit() ? 'depo' : 'withdraw');
            if (empty($webhookUrl)) {
                Log::warning('No webhook URL for transaction type', ['type' => $transaction->isDeposit() ? 'depo' : 'withdraw']);
                return false;
            }
            
            $location = $this->getTransactionLocation($transaction);
            $extraData = $this->parseTransactionNotes($transaction->notes);
            
            // Create and send notification
            $embeds = $this->createApprovalEmbeds(
                $transaction,
                $action,
                $admin,
                $location,
                $extraData
            );

            $success = $this->sendDiscordWebhook($webhookUrl, $embeds, $transaction->id);
            
            // Mark as notified if successful
            if ($success) {
                $this->markAsNotified($transaction);
            }
            
            return $success;
        } catch (\Throwable $e) {
            Log::error('Failed to send approval notification', [
                'transaction_id' => $transaction->id,
                'action' => $action,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
    
    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */
    
    /**
     * Get the appropriate webhook URL based on transaction type.
     */
    protected function getWebhookUrl(string $type): ?string
    {
        $type = strtolower($type);
        
        if (in_array($type, ['depo', 'deposit', 'masuk'])) {
            return $this->depoWebhookUrl;
        } 
        
        if (in_array($type, ['withdraw', 'withdrawal', 'keluar'])) {
            return $this->withdrawWebhookUrl;
        }
        
        return null;
    }
    
    /**
     * Get the location name for a transaction.
     */
    protected function getTransactionLocation(Transaction $transaction): ?string
    {
        return $transaction->isDeposit() 
            ? optional($transaction->destinationLocation)->name 
            : optional($transaction->sourceLocation)->name;
    }

    /**
     * Check if a transaction has already been notified to Discord.
     */
    protected function hasBeenNotified(Transaction $transaction): bool
    {
        if ($transaction->relationLoaded('approval') && 
            $transaction->approval && 
            Schema::hasColumn('transaction_approvals', 'discord_notified') &&
            $transaction->approval->discord_notified) {
            
            Log::info('Skipping duplicate Discord notification', [
                'transaction_id' => $transaction->id
            ]);
            return true;
        }
        
        return false;
    }
    
    /**
     * Mark a transaction as notified to Discord.
     */
    protected function markAsNotified(Transaction $transaction): void
    {
        if ($transaction->approval && Schema::hasColumn('transaction_approvals', 'discord_notified')) {
            $transaction->approval->discord_notified = true;
            $transaction->approval->save();
            
            Log::info('Updated discord_notified flag', [
                'transaction_id' => $transaction->id, 
                'approval_id' => $transaction->approval->id
            ]);
        }
    }
    
    /**
     * Ensure all necessary relationships are loaded for Discord notifications.
     */
    protected function ensureRelationshipsLoaded(Transaction $transaction): void
    {
        // Define which relationships we need
        $needed = [
            'transactionType',
            'transactionItems.item',
            'createdBy',
            'sourceLocation',
            'destinationLocation'
        ];
        
        // Add approval if not already in the list
        if (!in_array('approval', $needed) && !in_array('approval.approver', $needed)) {
            $needed[] = 'approval.approver';
        }
        
        // Check which relationships need loading
        $toLoad = [];
        foreach ($needed as $relation) {
            $mainRelation = explode('.', $relation)[0];
            if (!$transaction->relationLoaded($mainRelation)) {
                $toLoad[] = $relation;
            }
        }
        
        // Load any missing relationships
        if (!empty($toLoad)) {
            $transaction->load($toLoad);
        }
    }
    
    /**
     * Format a user's name for display.
     */
    protected function formatUserName(?User $user): string
    {
        if (!$user) {
            return 'Unknown User';
        }
        
        if (!empty($user->username) && !empty($user->full_name)) {
            return $user->username . ' (' . $user->full_name . ')';
        } elseif (!empty($user->username)) {
            return $user->username;
        } elseif (!empty($user->full_name)) {
            return $user->full_name;
        }
        
        return 'Unknown User';
    }
    
    /**
     * Get the approver name from a transaction.
     */
    protected function getApproverName(Transaction $transaction): ?string
    {
        if ($transaction->approval && $transaction->approval->approver) {
            return $transaction->approval->approver->full_name;
        } elseif ($transaction->approval && $transaction->approval->approver_name) {
            return $transaction->approval->approver_name;
        }
        
        return null;
    }
    
    /*
    |--------------------------------------------------------------------------
    | Data Formatting Methods
    |--------------------------------------------------------------------------
    */
    
    /**
     * Parse transaction notes to extract structured data.
     */
    protected function parseTransactionNotes(?string $notes): array
    {
        $extraData = [
            'nama' => '',
            'kasus' => '',
            'bb' => '',
            'suspect_photo' => '',
            'bb_photo' => ''
        ];
        
        if (empty($notes)) {
            return $extraData;
        }
        
        // Extract data using regex patterns
        preg_match('/Nama: (.+?)(?=\n|$)/i', $notes, $namaMatch);
        preg_match('/Kasus: (.+?)(?=\n|$)/i', $notes, $kasusMatch);
        preg_match('/BB: ([\s\S]+?)(?=\nFoto Suspect:|Foto BB:|$)/i', $notes, $bbMatch);
        preg_match('/Foto Suspect: (.+?)(?=\n|$)/i', $notes, $suspectPhotoMatch);
        preg_match('/Foto BB: (.+?)(?=\n|$)/i', $notes, $bbPhotoMatch);
        
        // Populate the data array
        $extraData['nama'] = isset($namaMatch[1]) ? trim($namaMatch[1]) : '';
        $extraData['kasus'] = isset($kasusMatch[1]) ? trim($kasusMatch[1]) : '';
        $extraData['bb'] = isset($bbMatch[1]) ? trim($bbMatch[1]) : '';
        $extraData['suspect_photo'] = isset($suspectPhotoMatch[1]) ? trim($suspectPhotoMatch[1]) : '';
        $extraData['bb_photo'] = isset($bbPhotoMatch[1]) ? trim($bbPhotoMatch[1]) : '';
        
        return $extraData;
    }
    
    /**
     * Format transaction items into a readable string.
     */
    protected function formatTransactionItems(Transaction $transaction): string
    {
        if ($transaction->transactionItems->isEmpty()) {
            return 'No items';
        }
        
        return $transaction->transactionItems->map(function($item) {
            return "{$item->item->name} × {$item->quantity}";
        })->join("\n");
    }
    
    /**
     * Create a status badge text.
     */
    protected function createStatusBadge(string $status, ?string $approverName = null): string
    {
        switch ($status) {
            case 'approved':
                $badge = self::EMOJI['APPROVED'] . ' **Disetujui**';
                if ($approverName) {
                    $badge .= ' oleh ' . $approverName;
                }
                break;
                
            case 'rejected':
                $badge = self::EMOJI['REJECTED'] . ' **Ditolak**';
                if ($approverName) {
                    $badge .= ' oleh ' . $approverName;
                }
                break;
                
            default:
                $badge = self::EMOJI['PENDING'] . ' **Menunggu Persetujuan**';
                break;
        }
        
        return $badge;
    }
    
    /**
     * Format image URL to ensure it's publicly accessible.
     */
    protected function formatImageUrl(string $imageUrl): string
    {
        if (empty($imageUrl)) {
            return '';
        }

        // If URL is already absolute
        if (preg_match('/^https?:\/\//', $imageUrl)) {
            return $imageUrl;
        }

        // If URL is a storage path
        if (str_starts_with($imageUrl, 'storage/')) {
            return url($imageUrl);
        }

        // If URL is a relative path without storage/
        if (!str_starts_with($imageUrl, '/storage/')) {
            $imageUrl = '/storage/' . ltrim($imageUrl, '/');
        }

        // Return full URL
        return url($imageUrl);
    }
    
    /*
    |--------------------------------------------------------------------------
    | Discord Embed Creation Methods
    |--------------------------------------------------------------------------
    */
    
    /**
     * Create embeds for standard transaction notifications.
     */
    protected function createTransactionEmbeds(
        Transaction $transaction, 
        string $location, 
        string $userFullName, 
        ?string $approverName, 
        array $extraData
    ): array {
        $isDeposit = $transaction->isDeposit();
        
        // Set color based on transaction type and strike status
        $color = $transaction->is_strike 
            ? self::COLOR_RED 
            : ($isDeposit ? self::COLOR_BLUE : self::COLOR_YELLOW);
        
        // Create status badge text
        $statusBadge = $this->createStatusBadge($transaction->status, $approverName);
        
        // Create title with appropriate emoji
        $typeEmoji = $isDeposit ? self::EMOJI['DEPOSIT'] : self::EMOJI['WITHDRAW'];
        $title = "$typeEmoji Barang Bukti " . ($isDeposit ? 'Masuk' : 'Keluar');
        
        // Add STRIKE indicator to title if applicable
        if ($transaction->is_strike) {
            $title .= ' ' . self::EMOJI['STRIKE'] . ' **STRIKE**';
        }
        
        // Format items
        $itemsFormatted = $this->formatTransactionItems($transaction);
        
        // Create the main embed
        $embeds = [
            [
                'title' => $title,
                'description' => $statusBadge,
                'color' => $color,
                'fields' => [
                    [
                        'name' => self::EMOJI['ITEMS'] . ' Daftar Barang',
                        'value' => "```\n" . $itemsFormatted . "\n```",
                        'inline' => false
                    ],
                    [
                        'name' => self::EMOJI['LOCATION'] . ' Lokasi',
                        'value' => $location,
                        'inline' => true
                    ],
                    [
                        'name' => self::EMOJI['OFFICER'] . ' Petugas',
                        'value' => $userFullName,
                        'inline' => true
                    ],
                    [
                        'name' => self::EMOJI['DATE'] . ' Tanggal',
                        'value' => $transaction->transaction_date 
                            ? $transaction->transaction_date->format('d M Y H:i') 
                            : now()->format('d M Y H:i'),
                        'inline' => true
                    ]
                ],
                'footer' => [
                    'text' => 'Sistem Inventory • ' . now()->format('d M Y H:i'),
                    'icon_url' => 'https://cdn-icons-png.flaticon.com/512/2921/2921222.png'
                ],
                'timestamp' => now()->toIso8601String()
            ]
        ];
        
        // Add additional fields
        $this->addCommonFields($embeds[0], $transaction, $extraData);
        
        // Add photos if provided
        $this->addPhotoEmbeds($embeds, $extraData, $color);
        
        return $embeds;
    }
    
    /**
     * Create embeds for approval/rejection notifications.
     */
    protected function createApprovalEmbeds(
        Transaction $transaction,
        string $action,
        User $admin,
        string $location,
        array $extraData
    ): array {
        // Set color based on action and strike status
        $baseColor = $action === 'approved' ? self::COLOR_BLUE : self::COLOR_RED;
        $color = $transaction->is_strike ? self::COLOR_RED : $baseColor;
        
        // Create title with strike indicator
        $actionEmoji = $action === 'approved' ? self::EMOJI['APPROVED'] : self::EMOJI['REJECTED'];
        $title = "$actionEmoji Transaksi " . ($action === 'approved' ? 'Disetujui' : 'Ditolak');
        
        // Add STRIKE indicator to title if applicable
        if ($transaction->is_strike) {
            $title .= ' ' . self::EMOJI['STRIKE'] . ' **STRIKE**';
        }
        
        // Format items
        $itemsData = $this->formatTransactionItems($transaction);
        
        // Create the main embed
        $embeds = [
            [
                'title' => $title,
                'color' => $color,
                'fields' => [
                    [
                        'name' => self::EMOJI['ITEMS'] . ' Daftar Barang',
                        'value' => "```\n" . $itemsData . "\n```",
                        'inline' => false
                    ],
                    [
                        'name' => self::EMOJI['TRANSACTION_TYPE'] . ' Tipe Transaksi',
                        'value' => $transaction->isDeposit() ? 'Masuk (Deposit)' : 'Keluar (Withdrawal)',
                        'inline' => true
                    ],
                    [
                        'name' => self::EMOJI['LOCATION'] . ' Lokasi',
                        'value' => $location,
                        'inline' => true
                    ],
                    [
                        'name' => self::EMOJI['OFFICER'] . ' Dibuat Oleh',
                        'value' => optional($transaction->createdBy)->full_name ?? 'Unknown',
                        'inline' => true
                    ],
                    [
                        'name' => self::EMOJI['ADMIN'] . ' ' . ($action === 'approved' ? 'Disetujui' : 'Ditolak') . ' Oleh',
                        'value' => $admin->full_name,
                        'inline' => true
                    ],
                    [
                        'name' => self::EMOJI['TIME'] . ' Waktu',
                        'value' => now()->format('d M Y H:i'),
                        'inline' => true
                    ]
                ],
                'footer' => [
                    'text' => 'Sistem Inventory • ' . now()->format('d M Y H:i'),
                    'icon_url' => 'https://cdn-icons-png.flaticon.com/512/2921/2921222.png'
                ],
                'timestamp' => now()->toIso8601String()
            ]
        ];
        
        // Add additional fields
        $this->addCommonFields($embeds[0], $transaction, $extraData);
        
        // Add photos if provided
        $this->addPhotoEmbeds($embeds, $extraData, $color);
        
        return $embeds;
    }
    
    /**
     * Add common fields to an embed.
     */
    protected function addCommonFields(array &$embed, Transaction $transaction, array $extraData): void
    {
        // Add reference number if available
        if (!empty($transaction->reference_number)) {
            $embed['fields'][] = [
                'name' => self::EMOJI['REFERENCE'] . ' Referensi',
                'value' => '`' . $transaction->reference_number . '`',
                'inline' => true
            ];
        }
        
        // Add suspect name if provided
        if (!empty($extraData['nama'])) {
            $embed['fields'][] = [
                'name' => self::EMOJI['SUSPECT'] . ' Nama Tersangka',
                'value' => $extraData['nama'],
                'inline' => true
            ];
        }
        
        // Add case details if provided
        if (!empty($extraData['kasus'])) {
            $embed['fields'][] = [
                'name' => self::EMOJI['CASE'] . ' Detail Kasus',
                'value' => $extraData['kasus'],
                'inline' => false
            ];
        }
        
        // Add BB details if provided
        if (!empty($extraData['bb'])) {
            $embed['fields'][] = [
                'name' => self::EMOJI['EVIDENCE'] . ' Barang Bukti',
                'value' => $extraData['bb'],
                'inline' => false
            ];
        }
        
        // Only add STRIKE field if it's a strike transaction - ALWAYS AT THE BOTTOM
        if ($transaction->is_strike) {
            $embed['fields'][] = [
                'name' => self::EMOJI['STRIKE'] . ' STRIKE',
                'value' => '',
                'inline' => false
            ];
        }
    }
    
    /**
     * Add photo embeds to the embeds array.
     */
    protected function addPhotoEmbeds(array &$embeds, array $extraData, int $color): void
    {
        // Add suspect photo in a separate embed if provided
        if (!empty($extraData['suspect_photo'])) {
            $suspect_photo_url = $this->formatImageUrl($extraData['suspect_photo']);
            $embeds[] = [
                'title' => self::EMOJI['SUSPECT'] . ' Foto Suspect',
                'image' => [
                    'url' => $suspect_photo_url
                ],
                'color' => $color
            ];
        }
        
        // Add BB photo in a separate embed if provided
        if (!empty($extraData['bb_photo'])) {
            $bb_photo_url = $this->formatImageUrl($extraData['bb_photo']);
            $embeds[] = [
                'title' => self::EMOJI['EVIDENCE_PHOTO'] . ' Foto Barang Bukti',
                'image' => [
                    'url' => $bb_photo_url
                ],
                'color' => $color
            ];
        }
    }
    
    /**
     * Send a webhook to Discord.
     */
    protected function sendDiscordWebhook(string $webhookUrl, array $embeds, ?int $transactionId = null): bool
    {
        $message = [
            'content' => null,
            'embeds' => $embeds
        ];
        
        try {
            // Send the webhook using cURL
            $ch = curl_init($webhookUrl);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($message));
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            $success = $httpCode >= 200 && $httpCode < 300;
            
            if (!$success && $transactionId) {
                Log::error('Discord webhook failed', [
                    'http_code' => $httpCode,
                    'response' => $response,
                    'transaction_id' => $transactionId
                ]);
            }
            
            return $success;
        } catch (\Throwable $e) {
            if ($transactionId) {
                Log::error('Exception sending Discord webhook', [
                    'transaction_id' => $transactionId,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
            return false;
        }
    }
} 