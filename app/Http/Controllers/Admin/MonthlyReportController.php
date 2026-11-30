<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MonthlyReportController extends Controller
{
    /**
     * Hiển thị trang báo cáo tổng hợp tháng dành cho Quản trị viên.
     */
    public function index(Request $request): View
    {
        [$month, $year, $startDate, $endDate] = $this->resolveDateRange($request);

        $completedReservations = Reservation::with(['user', 'table', 'order'])
            ->where('status', 'completed')
            ->whereBetween('reservation_time', [$startDate, $endDate])
            ->orderBy('reservation_time', 'desc')
            ->get();

        $completedKitchenOrders = Order::with(['user', 'reservation.table', 'items.product'])
            ->where('status', 'completed')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate])
                    ->orWhereHas('reservation', function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('reservation_time', [$startDate, $endDate]);
                    });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $cookedDishesSummary = $this->calculateCookedDishesSummary($completedKitchenOrders);

        $totalCompletedTables = $completedReservations->count();
        $totalGuestsServed = $completedReservations->sum('guest_count');
        $totalCompletedOrders = $completedKitchenOrders->count();
        $totalDishesCooked = array_sum(array_column($cookedDishesSummary, 'total_quantity'));
        $totalKitchenRevenue = $completedKitchenOrders->sum('total_amount');

        $availableMonths = $this->getAvailableMonths();

        return view('admin.reports.monthly', compact(
            'month',
            'year',
            'startDate',
            'endDate',
            'completedReservations',
            'completedKitchenOrders',
            'cookedDishesSummary',
            'totalCompletedTables',
            'totalGuestsServed',
            'totalCompletedOrders',
            'totalDishesCooked',
            'totalKitchenRevenue',
            'availableMonths'
        ));
    }

    /**
     * Xuất báo cáo tháng ra file Excel (SpreadsheetML 2 sheet).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        [$month, $year, $startDate, $endDate] = $this->resolveDateRange($request);

        $completedReservations = Reservation::with(['user', 'table', 'order'])
            ->where('status', 'completed')
            ->whereBetween('reservation_time', [$startDate, $endDate])
            ->orderBy('reservation_time', 'asc')
            ->get();

        $completedKitchenOrders = Order::with(['user', 'reservation.table', 'items.product'])
            ->where('status', 'completed')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate])
                    ->orWhereHas('reservation', function ($q) use ($startDate, $endDate) {
                        $q->whereBetween('reservation_time', [$startDate, $endDate]);
                    });
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $cookedDishesSummary = $this->calculateCookedDishesSummary($completedKitchenOrders);

        $fileName = sprintf('Bao_cao_thang_%02d_%d.xls', $month, $year);

        return response()->streamDownload(function () use ($month, $year, $completedReservations, $completedKitchenOrders, $cookedDishesSummary) {
            echo $this->generateSpreadsheetXml($month, $year, $completedReservations, $completedKitchenOrders, $cookedDishesSummary);
        }, $fileName, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Xác định tháng, năm và khoảng ngày bắt đầu - kết thúc.
     *
     * @return array{0: int, 1: int, 2: Carbon, 3: Carbon}
     */
    private function resolveDateRange(Request $request): array
    {
        $period = $request->input('period');
        if (! empty($period) && preg_match('/^(\d{4})-(\d{2})$/', $period, $matches)) {
            $year = (int) $matches[1];
            $month = (int) $matches[2];
        } else {
            $month = (int) $request->input('month', Carbon::now()->month);
            $year = (int) $request->input('year', Carbon::now()->year);
        }

        if ($month < 1 || $month > 12) {
            $month = Carbon::now()->month;
        }

        if ($year < 2000 || $year > 2100) {
            $year = Carbon::now()->year;
        }

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        return [$month, $year, $startDate, $endDate];
    }

    /**
     * Tổng hợp danh sách món ăn bếp đã nấu trong tháng.
     *
     * @param  Collection<int, Order>  $orders
     * @return array<int, array{name: string, price: float, total_quantity: int, total_amount: float}>
     */
    private function calculateCookedDishesSummary($orders): array
    {
        $summary = [];

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $productId = $item->menu_item_id;
                $productName = $item->product ? $item->product->name : ('Món #'.$productId);

                if (! isset($summary[$productId])) {
                    $summary[$productId] = [
                        'name' => $productName,
                        'price' => (float) $item->price,
                        'total_quantity' => 0,
                        'total_amount' => 0.0,
                    ];
                }

                $summary[$productId]['total_quantity'] += (int) $item->quantity;
                $summary[$productId]['total_amount'] += ((float) $item->price * (int) $item->quantity);
            }
        }

        uasort($summary, function ($a, $b) {
            return $b['total_quantity'] <=> $a['total_quantity'];
        });

        return $summary;
    }

    /**
     * Lấy danh sách các tháng có dữ liệu hoặc 12 tháng gần nhất.
     *
     * @return array<int, array{value: string, label: string, month: int, year: int}>
     */
    private function getAvailableMonths(): array
    {
        $months = [];
        $current = Carbon::now()->startOfMonth();

        for ($i = 0; $i < 12; $i++) {
            $date = $current->copy()->subMonths($i);
            $months[] = [
                'value' => $date->format('Y-m'),
                'label' => 'Tháng '.$date->format('m/Y'),
                'month' => (int) $date->format('m'),
                'year' => (int) $date->format('Y'),
            ];
        }

        return $months;
    }

    /**
     * Tạo chuỗi XML SpreadsheetML chứa 2 sheet dữ liệu.
     *
     * @param  Collection<int, Reservation>  $reservations
     * @param  Collection<int, Order>  $orders
     * @param  array<int, array{name: string, price: float, total_quantity: int, total_amount: float}>  $dishesSummary
     */
    private function generateSpreadsheetXml(int $month, int $year, $reservations, $orders, array $dishesSummary): string
    {
        $totalTables = $reservations->count();
        $totalGuests = $reservations->sum('guest_count');
        $totalOrders = $orders->count();
        $totalDishes = array_sum(array_column($dishesSummary, 'total_quantity'));
        $totalRevenue = $orders->sum('total_amount');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>'."\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'."\n";
        $xml .= ' xmlns:o="urn:schemas-microsoft-com:office:office"'."\n";
        $xml .= ' xmlns:x="urn:schemas-microsoft-com:office:excel"'."\n";
        $xml .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"'."\n";
        $xml .= ' xmlns:html="http://www.w3.org/TR/REC-html40">'."\n";

        // Định nghĩa Styles
        $xml .= '<Styles>'."\n";
        $xml .= ' <Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="11"/></Style>'."\n";
        $xml .= ' <Style ss:ID="TitleBrand"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="16" ss:Bold="1" ss:Color="#A61919"/></Style>'."\n";
        $xml .= ' <Style ss:ID="TitleReport"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="13" ss:Bold="1" ss:Color="#1F2937"/></Style>'."\n";
        $xml .= ' <Style ss:ID="TitleTime"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Italic="1" ss:Color="#6B7280"/></Style>'."\n";

        $xml .= ' <Style ss:ID="KpiLabel"><Alignment ss:Horizontal="Left" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#374151"/><Interior ss:Color="#F3F4F6" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/></Borders></Style>'."\n";
        $xml .= ' <Style ss:ID="KpiValue"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#A61919"/><Interior ss:Color="#FFFFFF" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/></Borders></Style>'."\n";

        $xml .= ' <Style ss:ID="TableHeader"><Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/><Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#A61919" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#6B0C0C"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#6B0C0C"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#6B0C0C"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#6B0C0C"/></Borders></Style>'."\n";
        $xml .= ' <Style ss:ID="TableHeaderGold"><Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/><Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#1F2937"/><Interior ss:Color="#D4AF37" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#B89643"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#B89643"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#B89643"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#B89643"/></Borders></Style>'."\n";

        $xml .= ' <Style ss:ID="CellC"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/></Borders></Style>'."\n";
        $xml .= ' <Style ss:ID="CellL"><Alignment ss:Horizontal="Left" ss:Vertical="Center" ss:WrapText="1"/><Font ss:FontName="Calibri" ss:Size="10"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/></Borders></Style>'."\n";
        $xml .= ' <Style ss:ID="CellR"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10"/><NumberFormat ss:Format="#,##0"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/></Borders></Style>'."\n";
        $xml .= ' <Style ss:ID="CellMoney"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10"/><NumberFormat ss:Format="#,##0 &quot;₫&quot;"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E5E7EB"/></Borders></Style>'."\n";

        $xml .= ' <Style ss:ID="TotalRow"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#A61919"/><Interior ss:Color="#FEF3C7" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#A61919"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#A61919"/></Borders></Style>'."\n";
        $xml .= ' <Style ss:ID="TotalRowMoney"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="11" ss:Bold="1" ss:Color="#A61919"/><Interior ss:Color="#FEF3C7" ss:Pattern="Solid"/><NumberFormat ss:Format="#,##0 &quot;₫&quot;"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#A61919"/><Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/><Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D1D5DB"/><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="2" ss:Color="#A61919"/></Borders></Style>'."\n";
        $xml .= '</Styles>'."\n";

        // ==========================================
        // SHEET 1: BÀN HOÀN THÀNH (NHÂN VIÊN)
        // ==========================================
        $xml .= '<Worksheet ss:Name="Bàn hoàn thành (Nhân viên)">'."\n";
        $xml .= ' <Table ss:DefaultRowHeight="20">'."\n";
        $xml .= '  <Column ss:Width="45"/>'."\n"; // STT
        $xml .= '  <Column ss:Width="90"/>'."\n"; // Mã đặt bàn
        $xml .= '  <Column ss:Width="110"/>'."\n"; // Tên bàn
        $xml .= '  <Column ss:Width="160"/>'."\n"; // Khách hàng
        $xml .= '  <Column ss:Width="110"/>'."\n"; // Số điện thoại
        $xml .= '  <Column ss:Width="80"/>'."\n";  // Số khách
        $xml .= '  <Column ss:Width="140"/>'."\n"; // Thời gian đặt bàn
        $xml .= '  <Column ss:Width="160"/>'."\n"; // Ghi chú
        $xml .= '  <Column ss:Width="120"/>'."\n"; // Trạng thái

        // Header Title
        $xml .= '  <Row ss:Height="28">'."\n";
        $xml .= '   <Cell ss:MergeAcross="8" ss:StyleID="TitleBrand"><Data ss:Type="String">NHÀ HÀNG TAM THANH - BÁO CÁO THÁNG '.$month.'/'.$year.'</Data></Cell>'."\n";
        $xml .= '  </Row>'."\n";

        $xml .= '  <Row ss:Height="22">'."\n";
        $xml .= '   <Cell ss:MergeAcross="8" ss:StyleID="TitleReport"><Data ss:Type="String">DANH SÁCH BÀN NHÂN VIÊN ĐÃ XÁC NHẬN HOÀN THÀNH</Data></Cell>'."\n";
        $xml .= '  </Row>'."\n";

        $xml .= '  <Row ss:Height="18">'."\n";
        $xml .= '   <Cell ss:MergeAcross="8" ss:StyleID="TitleTime"><Data ss:Type="String">Thời gian xuất báo cáo: '.Carbon::now()->format('d/m/Y H:i:s').'</Data></Cell>'."\n";
        $xml .= '  </Row>'."\n";

        $xml .= '  <Row ss:Height="12"></Row>'."\n"; // Empty row

        // KPI Box
        $xml .= '  <Row ss:Height="20">'."\n";
        $xml .= '   <Cell ss:MergeAcross="1" ss:StyleID="KpiLabel"><Data ss:Type="String">Tổng số bàn hoàn thành:</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="KpiValue"><Data ss:Type="Number">'.$totalTables.'</Data></Cell>'."\n";
        $xml .= '   <Cell ss:Index="5" ss:MergeAcross="1" ss:StyleID="KpiLabel"><Data ss:Type="String">Tổng số khách phục vụ:</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="KpiValue"><Data ss:Type="Number">'.$totalGuests.'</Data></Cell>'."\n";
        $xml .= '  </Row>'."\n";

        $xml .= '  <Row ss:Height="12"></Row>'."\n"; // Empty row

        // Table Header
        $xml .= '  <Row ss:Height="25">'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">STT</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Mã đặt bàn</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Vị trí bàn</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Tên khách hàng</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Số điện thoại</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Số khách</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Thời gian đặt bàn</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Ghi chú</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Trạng thái</Data></Cell>'."\n";
        $xml .= '  </Row>'."\n";

        if ($reservations->isEmpty()) {
            $xml .= '  <Row ss:Height="24">'."\n";
            $xml .= '   <Cell ss:MergeAcross="8" ss:StyleID="CellC"><Data ss:Type="String">Không có bàn nào hoàn thành trong tháng '.$month.'/'.$year.'</Data></Cell>'."\n";
            $xml .= '  </Row>'."\n";
        } else {
            $stt = 1;
            foreach ($reservations as $res) {
                $tableName = $res->table ? $res->table->name : 'Bàn #'.$res->table_id;
                $customerName = $res->user ? ($res->user->display_name ?: $res->user->name) : 'Khách vãng lai';
                $customerPhone = $res->user ? ($res->user->phone ?? '—') : '—';
                $resTime = $res->reservation_time ? $res->reservation_time->format('d/m/Y H:i') : '—';
                $note = $res->note ?: '—';

                $xml .= '  <Row ss:Height="22">'."\n";
                $xml .= '   <Cell ss:StyleID="CellC"><Data ss:Type="Number">'.$stt++.'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellC"><Data ss:Type="String">#RES-'.$res->id.'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellL"><Data ss:Type="String">'.htmlspecialchars($tableName, ENT_XML1, 'UTF-8').'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellL"><Data ss:Type="String">'.htmlspecialchars($customerName, ENT_XML1, 'UTF-8').'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellC"><Data ss:Type="String">'.htmlspecialchars($customerPhone, ENT_XML1, 'UTF-8').'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellR"><Data ss:Type="Number">'.$res->guest_count.'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellC"><Data ss:Type="String">'.$resTime.'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellL"><Data ss:Type="String">'.htmlspecialchars($note, ENT_XML1, 'UTF-8').'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellC"><Data ss:Type="String">Đã hoàn thành</Data></Cell>'."\n";
                $xml .= '  </Row>'."\n";
            }

            // Dòng tổng cộng
            $xml .= '  <Row ss:Height="24">'."\n";
            $xml .= '   <Cell ss:MergeAcross="4" ss:StyleID="TotalRow"><Data ss:Type="String">TỔNG CỘNG:</Data></Cell>'."\n";
            $xml .= '   <Cell ss:StyleID="TotalRow"><Data ss:Type="Number">'.$totalGuests.'</Data></Cell>'."\n";
            $xml .= '   <Cell ss:MergeAcross="2" ss:StyleID="TotalRow"><Data ss:Type="String">'.$totalTables.' bàn hoàn thành</Data></Cell>'."\n";
            $xml .= '  </Row>'."\n";
        }

        $xml .= ' </Table>'."\n";
        $xml .= '</Worksheet>'."\n";

        // ==========================================
        // SHEET 2: ĐƠN NẤU HOÀN THÀNH (BẾP)
        // ==========================================
        $xml .= '<Worksheet ss:Name="Đơn đã nấu (Bếp)">'."\n";
        $xml .= ' <Table ss:DefaultRowHeight="20">'."\n";
        $xml .= '  <Column ss:Width="45"/>'."\n"; // STT
        $xml .= '  <Column ss:Width="90"/>'."\n"; // Mã đơn
        $xml .= '  <Column ss:Width="110"/>'."\n"; // Bàn / Khách
        $xml .= '  <Column ss:Width="130"/>'."\n"; // Thời gian đặt
        $xml .= '  <Column ss:Width="320"/>'."\n"; // Món ăn đã nấu (Chi tiết)
        $xml .= '  <Column ss:Width="80"/>'."\n";  // Tổng số món
        $xml .= '  <Column ss:Width="130"/>'."\n"; // Tổng tiền
        $xml .= '  <Column ss:Width="120"/>'."\n"; // Trạng thái bếp

        // Header Title
        $xml .= '  <Row ss:Height="28">'."\n";
        $xml .= '   <Cell ss:MergeAcross="7" ss:StyleID="TitleBrand"><Data ss:Type="String">NHÀ HÀNG TAM THANH - BÁO CÁO THÁNG '.$month.'/'.$year.'</Data></Cell>'."\n";
        $xml .= '  </Row>'."\n";

        $xml .= '  <Row ss:Height="22">'."\n";
        $xml .= '   <Cell ss:MergeAcross="7" ss:StyleID="TitleReport"><Data ss:Type="String">DANH SÁCH ĐƠN HÀNG BẾP ĐÃ NẤU HOÀN THÀNH</Data></Cell>'."\n";
        $xml .= '  </Row>'."\n";

        $xml .= '  <Row ss:Height="18">'."\n";
        $xml .= '   <Cell ss:MergeAcross="7" ss:StyleID="TitleTime"><Data ss:Type="String">Thời gian xuất báo cáo: '.Carbon::now()->format('d/m/Y H:i:s').'</Data></Cell>'."\n";
        $xml .= '  </Row>'."\n";

        $xml .= '  <Row ss:Height="12"></Row>'."\n";

        // KPI Box
        $xml .= '  <Row ss:Height="20">'."\n";
        $xml .= '   <Cell ss:MergeAcross="1" ss:StyleID="KpiLabel"><Data ss:Type="String">Tổng số đơn bếp đã nấu:</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="KpiValue"><Data ss:Type="Number">'.$totalOrders.'</Data></Cell>'."\n";
        $xml .= '   <Cell ss:Index="4" ss:MergeAcross="1" ss:StyleID="KpiLabel"><Data ss:Type="String">Tổng số món đã chế biến:</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="KpiValue"><Data ss:Type="Number">'.$totalDishes.'</Data></Cell>'."\n";
        $xml .= '   <Cell ss:Index="7" ss:StyleID="KpiLabel"><Data ss:Type="String">Tổng tiền:</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="KpiValue"><Data ss:Type="String">'.number_format($totalRevenue, 0, ',', '.').' ₫</Data></Cell>'."\n";
        $xml .= '  </Row>'."\n";

        $xml .= '  <Row ss:Height="12"></Row>'."\n";

        // Table Header
        $xml .= '  <Row ss:Height="25">'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">STT</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Mã đơn hàng</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Bàn / Đơn</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Thời gian</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Chi tiết món ăn đã nấu</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Số món</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Tổng tiền</Data></Cell>'."\n";
        $xml .= '   <Cell ss:StyleID="TableHeader"><Data ss:Type="String">Trạng thái bếp</Data></Cell>'."\n";
        $xml .= '  </Row>'."\n";

        if ($orders->isEmpty()) {
            $xml .= '  <Row ss:Height="24">'."\n";
            $xml .= '   <Cell ss:MergeAcross="7" ss:StyleID="CellC"><Data ss:Type="String">Không có đơn nào bếp đã nấu hoàn thành trong tháng '.$month.'/'.$year.'</Data></Cell>'."\n";
            $xml .= '  </Row>'."\n";
        } else {
            $stt = 1;
            foreach ($orders as $order) {
                $tableInfo = 'Mua mang về';
                if ($order->reservation) {
                    $tableInfo = $order->reservation->table ? $order->reservation->table->name : ('Bàn #'.$order->reservation->table_id);
                }

                $itemsText = [];
                $orderTotalItems = 0;
                foreach ($order->items as $item) {
                    $pName = $item->product ? $item->product->name : ('Món #'.$item->menu_item_id);
                    $itemsText[] = $pName.' (SL: '.$item->quantity.')';
                    $orderTotalItems += $item->quantity;
                }
                $dishesList = implode(', ', $itemsText);

                $xml .= '  <Row ss:Height="26">'."\n";
                $xml .= '   <Cell ss:StyleID="CellC"><Data ss:Type="Number">'.$stt++.'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellC"><Data ss:Type="String">#ORD-'.$order->id.'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellL"><Data ss:Type="String">'.htmlspecialchars($tableInfo, ENT_XML1, 'UTF-8').'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellC"><Data ss:Type="String">'.$order->created_at->format('d/m/Y H:i').'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellL"><Data ss:Type="String">'.htmlspecialchars($dishesList, ENT_XML1, 'UTF-8').'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellR"><Data ss:Type="Number">'.$orderTotalItems.'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellMoney"><Data ss:Type="Number">'.$order->total_amount.'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellC"><Data ss:Type="String">Đã nấu xong</Data></Cell>'."\n";
                $xml .= '  </Row>'."\n";
            }

            // Dòng tổng cộng
            $xml .= '  <Row ss:Height="24">'."\n";
            $xml .= '   <Cell ss:MergeAcross="4" ss:StyleID="TotalRow"><Data ss:Type="String">TỔNG CỘNG: '.$totalOrders.' ĐƠN HÀNG</Data></Cell>'."\n";
            $xml .= '   <Cell ss:StyleID="TotalRow"><Data ss:Type="Number">'.$totalDishes.'</Data></Cell>'."\n";
            $xml .= '   <Cell ss:StyleID="TotalRowMoney"><Data ss:Type="Number">'.$totalRevenue.'</Data></Cell>'."\n";
            $xml .= '   <Cell ss:StyleID="TotalRow"><Data ss:Type="String">Hoàn tất</Data></Cell>'."\n";
            $xml .= '  </Row>'."\n";
        }

        // BẢNG PHỤ TRONG SHEET 2: TỔNG HỢP THEO MÓN ĂN
        if (! empty($dishesSummary)) {
            $xml .= '  <Row ss:Height="20"></Row>'."\n";
            $xml .= '  <Row ss:Height="22">'."\n";
            $xml .= '   <Cell ss:MergeAcross="4" ss:StyleID="TitleReport"><Data ss:Type="String">TỔNG HỢP SỐ LƯỢNG TỪNG MÓN ĂN BẾP ĐÃ NẤU</Data></Cell>'."\n";
            $xml .= '  </Row>'."\n";

            $xml .= '  <Row ss:Height="25">'."\n";
            $xml .= '   <Cell ss:StyleID="TableHeaderGold"><Data ss:Type="String">STT</Data></Cell>'."\n";
            $xml .= '   <Cell ss:MergeAcross="1" ss:StyleID="TableHeaderGold"><Data ss:Type="String">Tên món ăn</Data></Cell>'."\n";
            $xml .= '   <Cell ss:StyleID="TableHeaderGold"><Data ss:Type="String">Tổng số lượng đã nấu</Data></Cell>'."\n";
            $xml .= '   <Cell ss:StyleID="TableHeaderGold"><Data ss:Type="String">Thành tiền ước tính</Data></Cell>'."\n";
            $xml .= '  </Row>'."\n";

            $dishStt = 1;
            foreach ($dishesSummary as $dish) {
                $xml .= '  <Row ss:Height="22">'."\n";
                $xml .= '   <Cell ss:StyleID="CellC"><Data ss:Type="Number">'.$dishStt++.'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:MergeAcross="1" ss:StyleID="CellL"><Data ss:Type="String">'.htmlspecialchars($dish['name'], ENT_XML1, 'UTF-8').'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellR"><Data ss:Type="Number">'.$dish['total_quantity'].'</Data></Cell>'."\n";
                $xml .= '   <Cell ss:StyleID="CellMoney"><Data ss:Type="Number">'.$dish['total_amount'].'</Data></Cell>'."\n";
                $xml .= '  </Row>'."\n";
            }
        }

        $xml .= ' </Table>'."\n";
        $xml .= '</Worksheet>'."\n";

        $xml .= '</Workbook>'."\n";

        return $xml;
    }
}
