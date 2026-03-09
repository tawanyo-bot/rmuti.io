<?php
include "db.php";

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM borrow_forms WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("ไม่พบข้อมูล");
}

$data = $result->fetch_assoc();
$stmt->close();

// ฟังก์ชันแปลงตัวเลขเป็นเงินบาทไทย
function ThaiBahtConversion($amount_number) {
    $amount_number = number_format($amount_number, 2, '.', '');
    $pt = strpos($amount_number, '.');
    $number = substr($amount_number, 0, $pt);
    $fraction = substr($amount_number, $pt + 1);
    $ret = "";
    $baht = ReadNumber($number);
    if ($baht != "") $ret .= $baht . "บาท";
    $satang = ReadNumber($fraction);
    if ($satang != "") $ret .= $satang . "สตางค์";
    else $ret .= "ถ้วน";
    return $ret;
}

function ReadNumber($number) {
    $position_call = array("แสน", "หมื่น", "พัน", "ร้อย", "สิบ", "");
    $number_call = array("", "หนึ่ง", "สอง", "สาม", "สี่", "ห้า", "หก", "เจ็ด", "แปด", "เก้า");
    $number_len = strlen($number);
    $container = "";
    for ($i = 0; $i < $number_len; $i++) {
        $tmp = substr($number, $i, 1);
        if ($tmp != "0") {
            if ($i == ($number_len - 1) && $tmp == "1") $container .= "เอ็ด";
            elseif ($i == ($number_len - 2) && $tmp == "2") $container .= "ยี่";
            elseif ($i == ($number_len - 2) && $tmp == "1") $container .= "";
            else $container .= $number_call[$tmp];
            $container .= $position_call[$i + (6 - $number_len)];
        }
    }
    return $container;
}

// ฟังก์ชันแปลงวันที่เป็นภาษาไทย
function thaiDate($date) {
    if (empty($date) || $date == '0000-00-00') return '';
    $thai_month = array(
        '01' => 'มกราคม', '02' => 'กุมภาพันธ์', '03' => 'มีนาคม',
        '04' => 'เมษายน', '05' => 'พฤษภาคม', '06' => 'มิถุนายน',
        '07' => 'กรกฎาคม', '08' => 'สิงหาคม', '09' => 'กันยายน',
        '10' => 'ตุลาคม', '11' => 'พฤศจิกายน', '12' => 'ธันวาคม'
    );
    $date_obj = new DateTime($date);
    return $date_obj->format('d') . ' ' . $thai_month[$date_obj->format('m')] . ' ' . ($date_obj->format('Y') + 543);
}

$doc_date = !empty($data['doc_date']) ? $data['doc_date'] : date('Y-m-d');
$doc_date_thai = thaiDate($doc_date);
$supplyFee = $data['supplyFee'] ?? 0;
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ใบสำคัญรับเงินและแบบแจ้งข้อมูลการรับเงิน</title>
    <style>
        @font-face {
            font-family: 'THSarabunNew';
            src: url('https://fonts.googleapis.com/css2?family=Sarabun&display=swap');
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'THSarabunNew', sans-serif;
            font-size: 16px;
            background: #f0f0f0;
            line-height: 1.4;
        }

        .page {
            width: 210mm;
            height: 296mm; 
            padding: 15mm 20mm;
            margin: 10mm auto;
            background: white;
            position: relative;
            overflow: hidden;
        }

        .page:not(:last-child) { page-break-after: always; }

        .doc-number { text-align: right; font-weight: bold; margin-bottom: 5px; }
        .logo { text-align: center; margin-bottom: 5px; }
        .logo img { width: 90px; height: auto; }
        
        .header { text-align: center; margin-bottom: 10px; }
        .header h1 { font-size: 20px; font-weight: bold; text-decoration: underline; }
        .header .subtitle { font-size: 16px; font-weight: bold; }

        .date-row { text-align: right; margin: 5px 0 10px; }

        .form-content { margin-top: 10px; }
        .line-group { display: flex; align-items: baseline; margin: 4px 0; flex-wrap: wrap; gap: 5px; }
        .dotted { border-bottom: 1px dotted #000; flex-grow: 1; text-align: center; padding: 0 5px; min-width: 50px; }
        .fixed-dotted { border-bottom: 1px dotted #000; text-align: center; display: inline-block; padding: 0 5px; }

        .fee-table { width: 95%; margin: 15px auto; border-collapse: collapse; }
        .fee-table td { padding: 4px; }
        .amount-line { border-bottom: 1px solid #000; text-align: right; width: 120px; font-weight: bold; }
        .total-line { border-bottom: 2px double #000; text-align: right; width: 120px; font-weight: bold; }

        /* แก้ไขส่วนลายเซ็นให้อยู่ตรงกลาง */
        .signature-section { 
            margin-top: 30px; 
            display: flex; 
            flex-direction: column; 
            align-items: center; /* จัดเข้ากึ่งกลางแนวนอน */
            width: 100%; 
        }
        .sig-container {
            display: flex;
            justify-content: center; /* จัดบล็อกซ้ายขวาให้อยู่ตรงกลาง */
            width: 100%;
            gap: 50px; /* ระยะห่างระหว่างผู้รับเงินและผู้จ่ายเงิน */
        }
        .sig-box { 
            text-align: center; 
            width: 280px; 
            line-height: 1.8; 
        }
        .sig-line { 
            border-bottom: 1px solid #000; 
            width: 180px; 
            display: inline-block; 
            vertical-align: bottom;
        }

        .checkbox-item { display: flex; align-items: center; margin: 4px 0; gap: 8px; }
        .checkbox-box { width: 14px; height: 14px; border: 1.5px solid #000; flex-shrink: 0; }

        @media print {
            body { background: none; }
            .page { margin: 0; border: none; box-shadow: none; width: 100%; height: 297mm; }
            @page { size: A4; margin: 0; }
        }
    </style>
</head>
<body>

<div class="page">
    <div class="doc-number">เอกสารหมายเลข 1</div>
    <div class="header"><h1>ใบสำคัญรับเงิน</h1></div>
    <div class="logo"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c6/Logo_rmuti.png/512px-Logo_rmuti.png" alt="Logo"></div>
    <div class="header">
        <div class="subtitle">มหาวิทยาลัยเทคโนโลยีราชมงคลอีสาน วิทยาเขตขอนแก่น</div>
        <div class="subtitle">ภาคเรียนที่ <?= htmlspecialchars($data['semester'] ?? '2') ?> ปีการศึกษา <?= htmlspecialchars($data['eduYear']) ?></div>
    </div>

    <div class="date-row">วันที่ <span class="fixed-dotted" style="width: 60mm;"><?= $doc_date_thai ?></span></div>

    <div class="form-content">
        <div class="line-group">
            <span>(ชื่อผู้ปกครอง) ข้าพเจ้า (นาย/นาง/นางสาว)</span>
            <span class="dotted"><?= htmlspecialchars($data['parentName']) ?></span>
        </div>
        <div class="line-group">
            <span>อยู่บ้านเลขที่</span><span class="fixed-dotted" style="width: 25mm;"><?= $data['address'] ?></span>
            <span>ถนน</span><span class="fixed-dotted" style="width: 40mm;"><?= $data['self_road'] ?: '-' ?></span>
            <span>แขวง/ตำบล</span><span class="dotted"><?= $data['address_subdistrict'] ?></span>
        </div>
        <div class="line-group">
            <span>อำเภอ/เขต</span><span class="fixed-dotted" style="width: 40mm;"><?= $data['address_district'] ?></span>
            <span>จังหวัด</span><span class="fixed-dotted" style="width: 40mm;"><?= $data['address_province'] ?></span>
            <span>รหัสไปรษณีย์</span><span class="dotted"><?= $data['address_zipcode'] ?></span>
        </div>
        <div class="line-group">
            <span>ผู้ปกครองของ (นักเรียนชื่อ)</span><span class="dotted"><?= $data['studentName'] ?></span>
        </div>
        <div class="line-group">
            <span>หมายเลขบัตรประชาชน ของนักศึกษา (13หลัก)</span><span class="dotted"><?= $data['idcard'] ?></span>
        </div>
        <div class="line-group">
            <span>ระดับชั้น ปีที่</span><span class="fixed-dotted" style="width: 20mm;"><?= $data['classYear'] ?></span>
            <span>สาขา</span><span class="fixed-dotted" style="width: 60mm;"><?= $data['major'] ?></span>
            <span>ภาคเรียน/ปีการศึกษา <?= htmlspecialchars($data['semester'] ?? '2') ?> / <?= htmlspecialchars($data['eduYear']) ?></span>
        </div>
        <p style="margin-top: 10px;">ช่วยรับสิทธิ์ ค่าอุปกรณ์การเรียนตามนโยบายสนับสนุน ค่าใช้จ่ายในการจัดการศึกษาตั้งแต่ระดับอนุบาลจนจบการศึกษาขั้นพื้นฐาน ดังนี้</p>

        <table class="fee-table">
            <tr>
                <td width="65%">ค่าอุปกรณ์การเรียน จำนวน</td>
                <td class="amount-line"><?= number_format($supplyFee, 2) ?></td>
                <td>บาท</td>
            </tr>
            <tr>
                <td style="font-weight: bold;">รวมทั้งสิ้น จำนวน</td>
                <td class="total-line"><?= number_format($supplyFee, 2) ?></td>
                <td>บาท</td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: center; padding-top: 10px;">( <?= ThaiBahtConversion($supplyFee) ?> )</td>
            </tr>
        </table>
    </div>

    <div class="signature-section">
        <div class="sig-container">
            <div class="sig-box">
                ลงชื่อ <span class="sig-line"></span> ผู้รับเงิน<br>
                ( <?= htmlspecialchars($data['parentName']) ?> )
            </div>
            <div class="sig-box">
                ลงชื่อ <span class="sig-line"></span> ผู้จ่ายเงิน<br>
                (..................................................)
            </div>
        </div>
    </div>
</div>

<div class="page">
    <div class="header"><h1>แบบแจ้งข้อมูลการรับเงินโอนผ่านระบบ KTB Corporate Online</h1></div>
    <div class="date-row">วันที่ <span class="fixed-dotted" style="width: 60mm;"><?= $doc_date_thai ?></span></div>
    
    <div style="margin-bottom: 10px;">เรียน รองอธิการบดีประจำวิทยาเขตขอนแก่น</div>

    <div class="form-content">
        <div class="line-group">
            <span>ข้าพเจ้า</span><span class="dotted"><?= htmlspecialchars($data['self_name'] ?: $data['parentName']) ?></span>
            <span>ตำแหน่ง</span><span class="fixed-dotted" style="width: 45mm;"><?= $data['self_position'] ?: 'ผู้ปกครอง' ?></span>
        </div>
        <div class="line-group">
            <span>เลขประจำตัวประชาชน</span><span class="dotted"><?= $data['self_idcard'] ?: $data['parentId'] ?></span>
        </div>
        
        <div class="line-group">
            <span>สํานักงาน/คณะ</span><span class="fixed-dotted" style="width: 50mm;"><?= htmlspecialchars($data['self_office'] ?: '-') ?></span>
            <span>สังกัดกรม</span><span class="fixed-dotted" style="width: 50mm;"><?= htmlspecialchars($data['self_department'] ?: '-') ?></span>
        </div>
        <div class="line-group">
            <span>กระทรวง</span><span class="dotted"><?= htmlspecialchars($data['self_ministry'] ?: '-') ?></span>
        </div>

        <div class="line-group">
            <span>อยู่บ้านเลขที่</span><span class="fixed-dotted" style="width: 25mm;"><?= $data['self_house_no'] ?: $data['address'] ?></span>
            <span>ซอย</span><span class="fixed-dotted" style="width: 35mm;"><?= $data['self_soi'] ?: '-' ?></span>
            <span>ถนน</span><span class="fixed-dotted" style="width: 40mm;"><?= $data['self_road'] ?: '-' ?></span>
        </div>
        <div class="line-group">
            <span>ตําบล/แขวง</span><span class="fixed-dotted" style="width: 45mm;"><?= $data['address_subdistrict'] ?></span>
            <span>อําเภอ/เขต</span><span class="fixed-dotted" style="width: 45mm;"><?= $data['address_district'] ?></span>
        </div>
        <div class="line-group">
            <span>จังหวัด</span><span class="fixed-dotted" style="width: 45mm;"><?= $data['address_province'] ?></span>
            <span>รหัสไปรษณีย์</span><span class="fixed-dotted" style="width: 30mm;"><?= $data['address_zipcode'] ?></span>
        </div>
        <div class="line-group">
            <span>เบอร์โทรศัพท์</span><span class="fixed-dotted" style="width: 55mm;"><?= $data['self_phone'] ?: $data['phone'] ?></span>
        </div>

        <p style="margin: 15px 0 5px; font-weight: bold;">ขอรับเงินผ่านระบบ KTB Corporate Online โดยได้แนบสำเนาสมุดบัญชีเงินฝากและสำเนาบัตรประชาชน ดังนี้:</p>

        <div class="checkbox-item"><span class="checkbox-box"></span> บัญชีเงินฝากธนาคาร สาขา <span class="dotted"><?= htmlspecialchars($data['bank_branch'] ?: '-') ?></span></div>
        <div class="checkbox-item">
            <span class="checkbox-box"></span> ประเภทบัญชี <span class="fixed-dotted" style="width: 30mm;"><?= htmlspecialchars($data['bank_type'] ?: 'ออมทรัพย์') ?></span>
            <span>เลขที่บัญชี</span><span class="dotted"><?= $data['bank_account'] ?: $data['bankAccount'] ?></span>
        </div>

        <p style="margin-top: 15px;">ช่องทางแจ้งผลการโอนเงิน:</p>
        <div class="checkbox-item"><span class="checkbox-box"></span> ข้อความแจ้งเตือนผ่านโทรศัพท์มือถือ (SMS) ที่เบอร์โทรศัพท์: <span class="fixed-dotted" style="width: 40mm;"><?= $data['self_phone'] ?: $data['phone'] ?></span></div>
        <div class="checkbox-item"><span class="checkbox-box"></span> จดหมายอิเล็กทรอนิกส์ (E-Mail) ตาม email address: <span class="dotted"><?= $data['email'] ?: '-' ?></span></div>
    </div>

    <div class="signature-section" style="margin-top: 40px;">
        <div class="sig-box">
            ลงชื่อ <span class="sig-line"></span> ผู้มีสิทธิรับเงิน<br>
            ( <?= htmlspecialchars($data['self_name'] ?: $data['parentName']) ?> )
        </div>
    </div>
</div>

<script>
    window.onload = function() {
        window.print();
    }
</script>
</body>
</html>