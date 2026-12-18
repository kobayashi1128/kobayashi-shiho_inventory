<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StockMovementSeeder extends Seeder
{
    public function run(): void
    {
        $items = Item::pluck('id', 'item_code');
        $yamada = User::where('email', 'yamada@example.com')->firstOrFail()->id;
        $sato = User::where('email', 'sato@example.com')->firstOrFail()->id;

        // [item_code, user_id, type, quantity, note, days_ago]
        $movements = [
            // ITM-0001 (在庫: 52 / 発注点: 20)
            ['ITM-0001', $sato, 'in', 40, '定期発注分', 15],
            ['ITM-0001', $yamada, 'out', 8, '営業部へ支給', 10],
            ['ITM-0001', $sato, 'in', 20, '追加発注分', 5],

            // ITM-0002 (在庫: 30 / 発注点: 15)
            ['ITM-0002', $yamada, 'in', 30, '初回入庫', 20],

            // ITM-0003 (在庫: 4 / 発注点: 10 ※発注点以下)
            ['ITM-0003', $sato, 'in', 10, '定期発注分', 14],
            ['ITM-0003', $yamada, 'out', 6, '営業部へ', 3],

            // ITM-0004 (在庫: 18 / 発注点: 10)
            ['ITM-0004', $yamada, 'in', 20, '初回入庫', 18],
            ['ITM-0004', $sato, 'out', 2, '総務部使用', 6],

            // ITM-0005 (在庫: 0 / 発注点: 5 ※在庫0個・発注点以下)
            ['ITM-0005', $sato, 'in', 3, '定期発注分', 25],
            ['ITM-0005', $yamada, 'out', 3, '3階複合機交換', 4],

            // ITM-0006 (在庫: 12 / 発注点: 5)
            ['ITM-0006', $yamada, 'in', 12, '初回入庫', 19],

            // ITM-0007 (在庫: 15 / 発注点: 5)
            ['ITM-0007', $sato, 'in', 15, '初回入庫', 19],

            // ITM-0008 (在庫: 5 / 発注点: 10 ※発注点以下)
            ['ITM-0008', $yamada, 'in', 10, '初回入庫', 17],
            ['ITM-0008', $sato, 'out', 5, '新入社員配布用', 2],

            // ITM-0009 (在庫: 14 / 発注点: 5)
            ['ITM-0009', $sato, 'in', 14, '初回入庫', 16],

            // ITM-0010 (在庫: 35 / 発注点: 20)
            ['ITM-0010', $yamada, 'in', 40, '定期発注分', 12],
            ['ITM-0010', $sato, 'out', 5, '各フロア補充', 7],

            // ITM-0011 (在庫: 25 / 発注点: 15)
            ['ITM-0011', $sato, 'in', 25, '定期発注分', 12],

            // ITM-0012 (在庫: 8 / 発注点: 15 ※発注点以下)
            ['ITM-0012', $yamada, 'in', 15, '初回入庫', 15],
            ['ITM-0012', $sato, 'out', 7, '会議室補充', 1],

            // ITM-0013 (在庫: 18 / 発注点: 10)
            ['ITM-0013', $sato, 'in', 18, '初回入庫', 14],

            // ITM-0014 (在庫: 48 / 発注点: 24)
            ['ITM-0014', $yamada, 'in', 48, 'ケース発注（2箱）', 10],

            // ITM-0015 (在庫: 36 / 発注点: 24)
            ['ITM-0015', $sato, 'in', 48, 'ケース発注（2箱）', 10],
            ['ITM-0015', $yamada, 'out', 12, '来客会議用', 3],

            // ITM-0016 (在庫: 20 / 発注点: 10)
            ['ITM-0016', $yamada, 'in', 20, '初回入庫', 11],

            // ITM-0017 (在庫: 16 / 発注点: 10)
            ['ITM-0017', $sato, 'in', 16, '初回入庫', 11],

            // ITM-0018 (在庫: 22 / 発注点: 10)
            ['ITM-0018', $yamada, 'in', 22, '初回入庫', 9],

            // ITM-0019 (在庫: 30 / 発注点: 15)
            ['ITM-0019', $sato, 'in', 30, '初回入庫', 8],

            // ITM-0020 (在庫: 10 / 発注点: 5)
            ['ITM-0020', $yamada, 'in', 10, '初回入庫', 8],
        ];

        $stockTotals = [];

        foreach ($movements as [$code, $userId, $type, $qty, $note, $daysAgo]) {
            $itemId = $items[$code];
            $time = Carbon::now()->subDays($daysAgo)->setTime(10, 0);

            StockMovement::create([
                'item_id' => $itemId,
                'user_id' => $userId,
                'type' => $type,
                'quantity' => $qty,
                'note' => $note,
                'created_at' => $time,
                'updated_at' => $time,
            ]);

            $stockTotals[$itemId] = ($stockTotals[$itemId] ?? 0) + ($type === 'in' ? $qty : -$qty);
        }

        // 入出庫履歴の合計から各商品の在庫数を更新
        foreach ($stockTotals as $itemId => $stock) {
            Item::where('id', $itemId)->update(['stock' => $stock]);
        }
    }
}