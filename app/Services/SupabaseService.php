<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SupabaseService
{
    protected string $url;
    protected string $anonKey;
    protected ?string $serviceKey;

    public function __construct(string $url, string $anonKey, ?string $serviceKey = null)
    {
        $this->url = rtrim($url, '/');
        $this->anonKey = $anonKey;
        $this->serviceKey = $serviceKey;
    }

    /**
     * Get the REST API URL for a table
     */
    protected function getTableUrl(string $table): string
    {
        return "{$this->url}/rest/v1/{$table}";
    }

    /**
     * Get headers for API requests
     */
    protected function getHeaders(bool $useServiceKey = false): array
    {
        $key = $useServiceKey && $this->serviceKey ? $this->serviceKey : $this->anonKey;

        return [
            'apikey' => $key,
            'Authorization' => "Bearer {$key}",
            'Content-Type' => 'application/json',
            'Prefer' => 'return=representation',
        ];
    }

    /**
     * Insert a record into a table
     */
    public function insert(string $table, array $data): array
    {
        $response = Http::withHeaders($this->getHeaders(true))
            ->post($this->getTableUrl($table), $data);

        if ($response->failed()) {
            throw new \Exception("Supabase insert failed: " . $response->body());
        }

        return $response->json()[0] ?? [];
    }

    /**
     * Select records from a table
     */
    public function select(string $table, string $columns = '*', array $filters = []): array
    {
        $url = $this->getTableUrl($table) . "?select={$columns}";

        foreach ($filters as $column => $value) {
            if (is_array($value)) {
                $operator = $value['operator'] ?? 'eq';
                $val = $value['value'];
                $url .= "&{$column}={$operator}.{$val}";
            } else {
                $url .= "&{$column}=eq.{$value}";
            }
        }

        $response = Http::withHeaders($this->getHeaders(true))->get($url);

        if ($response->failed()) {
            throw new \Exception("Supabase select failed: " . $response->body());
        }

        return $response->json() ?? [];
    }

    /**
     * Update records in a table
     */
    public function update(string $table, array $data, array $filters): array
    {
        $url = $this->getTableUrl($table) . '?';

        $filterParts = [];
        foreach ($filters as $column => $value) {
            $filterParts[] = "{$column}=eq.{$value}";
        }
        $url .= implode('&', $filterParts);

        $response = Http::withHeaders($this->getHeaders(true))
            ->patch($url, $data);

        if ($response->failed()) {
            throw new \Exception("Supabase update failed: " . $response->body());
        }

        return $response->json() ?? [];
    }

    /**
     * Delete records from a table
     */
    public function delete(string $table, array $filters): bool
    {
        $url = $this->getTableUrl($table) . '?';

        $filterParts = [];
        foreach ($filters as $column => $value) {
            $filterParts[] = "{$column}=eq.{$value}";
        }
        $url .= implode('&', $filterParts);

        $response = Http::withHeaders($this->getHeaders(true))->delete($url);

        return $response->successful();
    }

    /**
     * Create a new lead
     */
    public function createLead(array $data): array
    {
        $leadData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'] ?? null,
            'source' => $data['source'] ?? 'landing',
            'property_id' => $data['property_id'] ?? null,
            'property_title' => $data['property_title'] ?? null,
            'status' => 'new',
            'created_at' => now()->toISOString(),
            'updated_at' => now()->toISOString(),
        ];

        return $this->insert(config('supabase.tables.leads', 'leads'), $leadData);
    }

    /**
     * Get all leads with optional filters
     */
    public function getLeads(array $filters = []): array
    {
        return $this->select(
            config('supabase.tables.leads', 'leads'),
            '*',
            $filters
        );
    }

    /**
     * Get a single lead by ID
     */
    public function getLead(string $id): ?array
    {
        $results = $this->select(
            config('supabase.tables.leads', 'leads'),
            '*',
            ['id' => $id]
        );

        return $results[0] ?? null;
    }

    /**
     * Update lead status
     */
    public function updateLeadStatus(string $id, string $status): array
    {
        return $this->update(
            config('supabase.tables.leads', 'leads'),
            ['status' => $status, 'updated_at' => now()->toISOString()],
            ['id' => $id]
        );
    }

    /**
     * Add note to a lead
     */
    public function addLeadNote(string $leadId, string $note, string $userId): array
    {
        return $this->insert(config('supabase.tables.lead_notes', 'lead_notes'), [
            'lead_id' => $leadId,
            'note' => $note,
            'user_id' => $userId,
            'created_at' => now()->toISOString(),
        ]);
    }

    /**
     * Get notes for a lead
     */
    public function getLeadNotes(string $leadId): array
    {
        return $this->select(
            config('supabase.tables.lead_notes', 'lead_notes'),
            '*',
            ['lead_id' => $leadId]
        );
    }

    /**
     * Get lead statistics
     */
    public function getLeadStats(): array
    {
        $leads = $this->getLeads();

        $stats = [
            'total' => count($leads),
            'by_status' => [],
            'by_source' => [],
            'recent' => [],
        ];

        foreach ($leads as $lead) {
            $status = $lead['status'] ?? 'unknown';
            $source = $lead['source'] ?? 'unknown';

            $stats['by_status'][$status] = ($stats['by_status'][$status] ?? 0) + 1;
            $stats['by_source'][$source] = ($stats['by_source'][$source] ?? 0) + 1;
        }

        // Get recent leads (last 10)
        usort($leads, fn($a, $b) => strtotime($b['created_at']) - strtotime($a['created_at']));
        $stats['recent'] = array_slice($leads, 0, 10);

        return $stats;
    }

    /**
     * Authenticate user via Supabase Auth
     */
    public function signIn(string $email, string $password): array
    {
        $response = Http::withHeaders([
            'apikey' => $this->anonKey,
            'Content-Type' => 'application/json',
        ])->post("{$this->url}/auth/v1/token?grant_type=password", [
            'email' => $email,
            'password' => $password,
        ]);

        if ($response->failed()) {
            throw new \Exception("Authentication failed: " . $response->body());
        }

        return $response->json();
    }

    /**
     * Sign out user
     */
    public function signOut(string $accessToken): bool
    {
        $response = Http::withHeaders([
            'apikey' => $this->anonKey,
            'Authorization' => "Bearer {$accessToken}",
            'Content-Type' => 'application/json',
        ])->post("{$this->url}/auth/v1/logout");

        return $response->successful();
    }

    /**
     * Get current user from token
     */
    public function getUser(string $accessToken): ?array
    {
        $response = Http::withHeaders([
            'apikey' => $this->anonKey,
            'Authorization' => "Bearer {$accessToken}",
        ])->get("{$this->url}/auth/v1/user");

        if ($response->failed()) {
            return null;
        }

        return $response->json();
    }
}
