<?php

namespace App\Features\ParserEssentials\Actions;

use App\Features\Users\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class GetParserEmailsAction
{
    public function execute(): array
    {
        $envEmails = $this->getEnvironmentEmails();
        
        $adminEmails = $this->getIntelsatAdminEmails();
        
        return $envEmails->merge($adminEmails)
            ->unique()
            ->values()
            ->toArray();
    }
    
    private function getEnvironmentEmails(): Collection
    {
        return collect(explode(',', env('PARSER_EMAILS', 'kylyn.l@shakewell.agency')))
            ->map(fn($email) => trim($email))
            ->filter()
            ->values();
    }
    
    private function getIntelsatAdminEmails(): Collection
    {
        if (!class_exists(User::class)) {
            return collect();
        }
        
        try {
            return User::role('intelsat-admin')
                ->pluck('email')
                ->filter();
        } catch (\Exception $e) {
            Log::warning('Could not fetch intelsat-admin emails: ' . $e->getMessage());
            return collect();
        }
    }
}
