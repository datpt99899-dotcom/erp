<?php
declare(strict_types=1);

final class ToKhaiThueController extends Controller
{
    public function xem(array $t): void
    {
        $nam = $this->nhap_so('nam') ?: (int) date('Y');
        $loai_ky = $this->nhap('loai_ky') === 'quy' ? 'quy' : 'thang';
        $mac_dinh = $loai_ky === 'quy' ? (int) ceil((int) date('n') / 3) : (int) date('n');
        $ky = $this->nhap_so('ky') ?: $mac_dinh;
        $ky = max(1, min($loai_ky === 'quy' ? 4 : 12, $ky));
        $nam = max(2000, min(2100, $nam));
        $kq = ToKhaiThue::tinh($nam, $loai_ky, $ky);
        if ($this->nhap('xuat') === '1') {
            $mat = [['Thuế GTGT đầu ra', 'Giá trị hàng bán chưa thuế', $kq['ra']['tien']], ['Thuế GTGT đầu ra', 'Thuế GTGT đầu ra (đơn bán trừ hàng khách trả)', $kq['ra']['thue']],
                ['Thuế GTGT đầu vào', 'Giá trị hàng mua chưa thuế', $kq['vao']['tien']], ['Thuế GTGT đầu vào', 'Thuế GTGT đầu vào (hóa đơn mua trừ hàng trả NCC)', $kq['vao']['thue']],
                ['Kết quả', 'Thuế GTGT phải nộp', $kq['gtgt_phai_nop']], ['Kết quả', 'Thuế GTGT còn được khấu trừ chuyển kỳ sau', $kq['gtgt_con_khau_tru']], ['Kết quả', 'Thuế TNCN đã khấu trừ từ bảng lương', $kq['tncn']]];
            foreach ($kq['theo_ts'] as $ts => $d) {
                array_push($mat, ['Theo thuế suất ' . $ts . '%', 'Doanh thu chưa thuế', $d['ra_tien']], ['Theo thuế suất ' . $ts . '%', 'Thuế đầu ra', $d['ra_thue']], ['Theo thuế suất ' . $ts . '%', 'Mua vào chưa thuế', $d['vao_tien']], ['Theo thuế suất ' . $ts . '%', 'Thuế đầu vào', $d['vao_thue']]);
            }
            $this->xuat_excel('nop_thue.xuat', 'to_khai_thue_' . $nam . '_' . $loai_ky . $ky, 'Tờ khai thuế', ['Nhóm', 'Chỉ tiêu', 'Số tiền'], $mat);
        }
        $this->hien('nop_thue/to_khai', ['tieu_de' => 'Tờ khai thuế', 'kq' => $kq, 'nam' => $nam, 'loai_ky' => $loai_ky, 'ky' => $ky, 'LOAI' => ToKhaiThue::LOAI]);
    }
}
