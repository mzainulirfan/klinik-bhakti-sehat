<?php

namespace App\Controllers;

use App\Models\PasswordResetRequestModel;

class Notifications extends BaseController
{
    public function index()
    {
        $rawRole = session('user_role') ?: '';
        $roles = array_map('trim', explode(',', strtolower($rawRole)));
        $permissions = session('user_permissions') ?: [];
        $canManageUsers = in_array('owner', $roles, true) || in_array('user', $permissions, true);

        if (!$canManageUsers) {
            return $this->response
                ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->setJSON([
                'count' => 0,
                'items' => [],
            ]);
        }

        $resetRequestModel = new PasswordResetRequestModel();
        $pendingRequests = $resetRequestModel
            ->where('status', 'pending')
            ->orderBy('requested_at', 'DESC')
            ->limit(5)
            ->findAll();

        $canceledRequests = (new PasswordResetRequestModel())
            ->where('status', 'canceled')
            ->where('completed_at >=', date('Y-m-d H:i:s', strtotime('-24 hours')))
            ->orderBy('completed_at', 'DESC')
            ->limit(5)
            ->findAll();

        $pendingItems = array_map(static function (array $request): array {
            $name = $request['nama'] ?: $request['username'];

            return [
                'type' => 'password_reset',
                'title' => 'Permintaan reset kata sandi',
                'message' => $name . ' meminta reset kata sandi.',
                'time' => $request['requested_at'],
                'url' => '/pengaturan?tab=reset-password',
            ];
        }, $pendingRequests);

        $canceledItems = array_map(static function (array $request): array {
            $name = $request['nama'] ?: $request['username'];

            return [
                'type' => 'password_reset_canceled',
                'title' => 'Request reset dibatalkan',
                'message' => $name . ' membatalkan permintaan reset kata sandi.',
                'time' => $request['completed_at'] ?: $request['requested_at'],
                'url' => '/pengaturan?tab=reset-password',
            ];
        }, $canceledRequests);

        $items = array_merge($pendingItems, $canceledItems);
        usort($items, static fn (array $a, array $b): int => strcmp((string) $b['time'], (string) $a['time']));
        $items = array_slice($items, 0, 5);

        return $this->response
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setJSON([
            'count' => count($items),
            'items' => $items,
        ]);
    }
}
