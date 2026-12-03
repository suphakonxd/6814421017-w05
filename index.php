<?php
$pageTitle = "แบบฟอร์มสมัครสมาชิกสระว่ายน้ำชลเดชน์ - suphakon";
include 'includes/header.php';
include 'includes/navbar.php';

// ฟังก์ชันกรองข้อมูลขั้นต้นเพื่อความปลอดภัย (Sanitization)
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// ประกาศตัวแปรเก็บข้อมูลและตัวแปรเก็บ Error
$fullname = $email = $phone = $birthdate = $gender = $member_type = $time_slot = $note = "";
$equipments = [];
$errors = [];
$isSubmitted = false;

// ตรวจสอบเมื่อมีการส่งฟอร์มแบบ POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. ตรวจสอบชื่อ - นามสกุล
    if (empty($_POST["fullname"])) {
        $errors["fullname"] = "กรุณากรอกชื่อ - นามสกุล";
    } else {
        $fullname = test_input($_POST["fullname"]);
        if (mb_strlen($fullname) < 3) {
            $errors["fullname"] = "ชื่อ - นามสกุลต้องมีอย่างน้อย 3 ตัวอักษร";
        }
    }

    // 2. ตรวจสอบอีเมล
    if (empty($_POST["email"])) {
        $errors["email"] = "กรุณากรอกอีเมล";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "รูปแบบอีเมลไม่ถูกต้อง (เช่น name@example.com)";
        }
    }

    // 3. ตรวจสอบเบอร์โทรศัพท์
    if (empty($_POST["phone"])) {
        $errors["phone"] = "กรุณากรอกเบอร์โทรศัพท์";
    } else {
        $phone = test_input($_POST["phone"]);
        if (!preg_match("/^0[0-9]{9}$/", $phone)) {
            $errors["phone"] = "เบอร์โทรศัพท์ต้องขึ้นต้นด้วย 0 และมีตัวเลข 10 หลัก";
        }
    }

    // 4. ตรวจสอบวันเดือนปีเกิด
    if (empty($_POST["birthdate"])) {
        $errors["birthdate"] = "กรุณาเลือกวันเดือนปีเกิด";
    } else {
        $birthdate = test_input($_POST["birthdate"]);
        if ($birthdate > date("Y-m-d")) {
            $errors["birthdate"] = "วันเกิดต้องไม่เกินวันที่ปัจจุบัน";
        }
    }

    // 5. ตรวจสอบเพศ
    if (empty($_POST["gender"])) {
        $errors["gender"] = "กรุณาเลือกเพศ";
    } else {
        $gender = test_input($_POST["gender"]);
        if (!in_array($gender, ["ชาย", "หญิง", "ไม่ระบุ"])) {
            $errors["gender"] = "ข้อมูลเพศไม่ถูกต้อง";
        }
    }

    // 6. ตรวจสอบประเภทสมาชิก
    if (empty($_POST["member_type"])) {
        $errors["member_type"] = "กรุณาเลือกประเภทสมาชิก";
    } else {
        $member_type = test_input($_POST["member_type"]);
        if (!in_array($member_type, ["2000", "10000"])) {
            $errors["member_type"] = "ประเภทสมาชิกไม่ถูกต้อง";
        }
    }

    // 7. ตรวจสอบรอบเวลาที่ใช้บริการ
    if (empty($_POST["time_slot"])) {
        $errors["time_slot"] = "กรุณาเลือกรอบเวลาที่สะดวกใช้บริการ";
    } else {
        $time_slot = test_input($_POST["time_slot"]);
    }

    // 8. อุปกรณ์เสริมที่ต้องการเช่า (Checkbox - ไม่บังคับ แต่กรองค่าทุกตัว)
    if (!empty($_POST["equipments"]) && is_array($_POST["equipments"])) {
        foreach ($_POST["equipments"] as $item) {
            $equipments[] = test_input($item);
        }
    }

    // 9. โรคประจำตัว / หมายเหตุเพิ่มเติม (Textarea)
    if (!empty($_POST["note"])) {
        $note = test_input($_POST["note"]);
    }

    // หากไม่มี Error ให้เปิดสถานะพร้อมแสดงผล
    if (empty($errors)) {
        $isSubmitted = true;
    }
}
?>

<main class="container mx-auto my-8 px-4 md:px-6 flex-grow max-w-2xl">
    <div class="bg-white border border-slate-300 rounded-xl p-6 md:p-8 shadow-sm text-slate-800">
        <h1 class="text-2xl font-bold text-emerald-600 border-b border-slate-200 pb-4 mb-6">
            แบบฟอร์มสมัครสมาชิกสระว่ายน้ำชลเดชน์
        </h1>

        <?php if ($isSubmitted): ?>
            <!-- ส่วนแสดงผลลัพธ์เมื่อผ่านการตรวจสอบข้อมูลทั้งหมด -->
            <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-6 space-y-3">
                <h2 class="text-lg font-bold text-emerald-800 border-b border-emerald-200 pb-2">
                    บันทึกข้อมูลการสมัครสมาชิกเรียบร้อยแล้ว
                </h2>

                <div class="space-y-2 text-sm pt-1">
                    <p><strong class="text-slate-900">1. ชื่อ - นามสกุล :</strong> <?php echo $fullname; ?></p>
                    <p><strong class="text-slate-900">2. อีเมล :</strong> <?php echo $email; ?></p>
                    <p><strong class="text-slate-900">3. โทรศัพท์ :</strong> <?php echo $phone; ?></p>
                    <p><strong class="text-slate-900">4. วันเดือนปีเกิด :</strong> <?php echo $birthdate; ?></p>
                    <p><strong class="text-slate-900">5. เพศ :</strong> <?php echo $gender; ?></p>
                    <p>
                        <strong class="text-slate-900">6. ประเภทสมาชิก :</strong> 
                        <?php echo ($member_type === "2000") ? "ประเภทสมาชิกปกติ (ปีละ 2,000 บาท)" : "ประเภทสมาชิกพรีเมียม (ปีละ 10,000 บาท)"; ?>
                    </p>
                    <p><strong class="text-slate-900">7. รอบเวลาที่สะดวก :</strong> <?php echo $time_slot; ?></p>
                    <p>
                        <strong class="text-slate-900">8. อุปกรณ์เสริมที่เช่า :</strong> 
                        <?php echo !empty($equipments) ? implode(", ", $equipments) : "ไม่มี"; ?>
                    </p>
                    <p>
                        <strong class="text-slate-900">โรคประจำตัว / หมายเหตุ :</strong> 
                        <?php echo !empty($note) ? nl2br($note) : "-"; ?>
                    </p>
                </div>

                <div class="pt-4">
                    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"
                       class="inline-block bg-slate-700 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                        &larr; กลับไปหน้ากรอกแบบฟอร์ม
                    </a>
                </div>
            </div>

        <?php else: ?>
            <!-- กล่องแจ้งเตือนรวมเมื่อกรอกข้อมูลผิด -->
            <?php if (!empty($errors)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-5 text-sm">
                    <strong>ไม่สามารถบันทึกข้อมูลได้:</strong> กรุณาตรวจสอบช่องที่มีข้อความแจ้งเตือนสีแดงด้านล่าง
                </div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate class="space-y-4">
                
                <!-- 1. ชื่อ - นามสกุล -->
                <div>
                    <label for="fullname" class="block font-medium text-slate-700">1. ชื่อ - นามสกุล <span class="text-red-500">*</span></label>
                    <input type="text" name="fullname" id="fullname" value="<?php echo $fullname; ?>" placeholder="กรอกชื่อสกุล"
                           class="w-full border <?php echo isset($errors['fullname']) ? 'border-red-500 bg-red-50' : 'border-slate-300'; ?> rounded-lg px-3 py-2 mt-1">
                    <?php if (isset($errors['fullname'])): ?>
                        <p class="text-red-600 text-xs mt-1"><?php echo $errors['fullname']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- 2. อีเมล & 3. โทรศัพท์ -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block font-medium text-slate-700">2. อีเมล <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" value="<?php echo $email; ?>" placeholder="กรอกเมล"
                               class="w-full border <?php echo isset($errors['email']) ? 'border-red-500 bg-red-50' : 'border-slate-300'; ?> rounded-lg px-3 py-2 mt-1">
                        <?php if (isset($errors['email'])): ?>
                            <p class="text-red-600 text-xs mt-1"><?php echo $errors['email']; ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="phone" class="block font-medium text-slate-700">3. โทรศัพท์ <span class="text-red-500">*</span></label>
                        <input type="tel" name="phone" id="phone" maxlength="10" value="<?php echo $phone; ?>" placeholder="08XXXXXXXX"
                               class="w-full border <?php echo isset($errors['phone']) ? 'border-red-500 bg-red-50' : 'border-slate-300'; ?> rounded-lg px-3 py-2 mt-1">
                        <?php if (isset($errors['phone'])): ?>
                            <p class="text-red-600 text-xs mt-1"><?php echo $errors['phone']; ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 4. วันเดือนปีเกิด & 5. เพศ -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="birthdate" class="block font-medium text-slate-700">4. วันเดือนปีเกิด <span class="text-red-500">*</span></label>
                        <input type="date" name="birthdate" id="birthdate" value="<?php echo $birthdate; ?>"
                               class="w-full border <?php echo isset($errors['birthdate']) ? 'border-red-500 bg-red-50' : 'border-slate-300'; ?> rounded-lg px-3 py-2 mt-1">
                        <?php if (isset($errors['birthdate'])): ?>
                            <p class="text-red-600 text-xs mt-1"><?php echo $errors['birthdate']; ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <span class="block font-medium text-slate-700">5. เพศ <span class="text-red-500">*</span></span>
                        <div class="flex items-center gap-4 mt-2.5">
                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                <input type="radio" name="gender" value="ชาย" <?php echo ($gender === "ชาย") ? "checked" : ""; ?>>
                                <span>ชาย</span>
                            </label>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                <input type="radio" name="gender" value="หญิง" <?php echo ($gender === "หญิง") ? "checked" : ""; ?>>
                                <span>หญิง</span>
                            </label>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                <input type="radio" name="gender" value="ไม่ระบุ" <?php echo ($gender === "ไม่ระบุ") ? "checked" : ""; ?>>
                                <span>ไม่ระบุ</span>
                            </label>
                        </div>
                        <?php if (isset($errors['gender'])): ?>
                            <p class="text-red-600 text-xs mt-1"><?php echo $errors['gender']; ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 6. ประเภทสมาชิก (จากโค้ดสระว่ายน้ำเดิม) -->
                <div>
                    <span class="block font-medium text-slate-700 mb-1">6. ประเภทสมาชิก <span class="text-red-500">*</span></span>
                    <div class="space-y-1.5 bg-slate-50 p-3 rounded-lg border <?php echo isset($errors['member_type']) ? 'border-red-500' : 'border-slate-200'; ?>">
                        <div>
                            <input type="radio" name="member_type" id="member_normal" value="2000" <?php echo ($member_type === "2000") ? "checked" : ""; ?>>
                            <label for="member_normal" class="cursor-pointer">ประเภทสมาชิกปกติ ปีละ 2,000 บาท</label>
                        </div>
                        <div>
                            <input type="radio" name="member_type" id="member_premium" value="10000" <?php echo ($member_type === "10000") ? "checked" : ""; ?>>
                            <label for="member_premium" class="cursor-pointer">ประเภทสมาชิกพรีเมียม ปีละ 10,000 บาท</label>
                        </div>
                    </div>
                    <?php if (isset($errors['member_type'])): ?>
                        <p class="text-red-600 text-xs mt-1"><?php echo $errors['member_type']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- 7. รอบเวลาที่สะดวกใช้บริการ -->
                <div>
                    <label for="time_slot" class="block font-medium text-slate-700">7. รอบเวลาที่สะดวกใช้บริการ <span class="text-red-500">*</span></label>
                    <select name="time_slot" id="time_slot"
                            class="w-full border <?php echo isset($errors['time_slot']) ? 'border-red-500 bg-red-50' : 'border-slate-300'; ?> rounded-lg px-3 py-2 mt-1 bg-white">
                        <option value="">-- เลือกรอบเวลา --</option>
                        <option value="รอบเช้า (06.00 - 10.00 น.)" <?php echo ($time_slot === "รอบเช้า (06.00 - 10.00 น.)") ? "selected" : ""; ?>>รอบเช้า (06.00 - 10.00 น.)</option>
                        <option value="รอบบ่าย (13.00 - 16.00 น.)" <?php echo ($time_slot === "รอบบ่าย (13.00 - 16.00 น.)") ? "selected" : ""; ?>>รอบบ่าย (13.00 - 16.00 น.)</option>
                        <option value="รอบเย็น (16.30 - 20.30 น.)" <?php echo ($time_slot === "รอบเย็น (16.30 - 20.30 น.)") ? "selected" : ""; ?>>รอบเย็น (16.30 - 20.30 น.)</option>
                    </select>
                    <?php if (isset($errors['time_slot'])): ?>
                        <p class="text-red-600 text-xs mt-1"><?php echo $errors['time_slot']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- 8. อุปกรณ์เสริมที่ต้องการเช่า (Checkbox) -->
                <div>
                    <span class="block font-medium text-slate-700 mb-1">8. อุปกรณ์เสริมที่ต้องการเช่า (เลือกได้หลายรายการ)</span>
                    <div class="flex flex-wrap gap-4 pt-1">
                        <?php
                        $eqList = ["หมวกว่ายน้ำ", "แว่นตาว่ายน้ำ", "โฟมฝึกว่ายน้ำ", "ล็อกเกอร์เก็บของ"];
                        foreach ($eqList as $eq):
                        ?>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                <input type="checkbox" name="equipments[]" value="<?php echo $eq; ?>"
                                       <?php echo in_array($eq, $equipments) ? "checked" : ""; ?>>
                                <span><?php echo $eq; ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 9. โรคประจำตัว / หมายเหตุเพิ่มเติม -->
                <div>
                    <label for="note" class="block font-medium text-slate-700">โรคประจำตัว / หมายเหตุเพิ่มเติม</label>
                    <textarea name="note" id="note" rows="2" placeholder="ระบุโรคประจำตัวหรือข้อมูลที่เจ้าหน้าที่ควรทราบ (ถ้ามี)"
                              class="w-full border border-slate-300 rounded-lg px-3 py-2 mt-1"><?php echo $note; ?></textarea>
                </div>

                <!-- ปุ่มส่งฟอร์ม -->
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-200">
                    <button type="reset" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                        ล้างข้อมูล
                    </button>
                    <input type="submit" value="Register"
                           class="bg-emerald-500 hover:bg-emerald-600 text-white font-medium px-6 py-2 rounded-lg cursor-pointer shadow-sm transition">
                </div>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php
include 'includes/footer.php';
?>