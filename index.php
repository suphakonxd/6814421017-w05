<?php
$pageTitle = "แบบฟอร์มลงทะเบียนและตรวจสอบข้อมูล - suphakon";
include 'includes/header.php';
include 'includes/navbar.php';

// ฟังก์ชันกรองข้อมูลขั้นต้นเพื่อความปลอดภัย (Sanitization)
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// กำหนดตัวแปรเก็บค่าและตัวแปรเก็บข้อความแจ้งเตือน Error
$student_id = $fullname = $email = $phone = $birthdate = $gender = $major = $note = "";
$skills = [];
$errors = [];
$isSubmitted = false;

// ตรวจสอบเมื่อมีการกดส่งฟอร์ม (POST)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. ตรวจสอบรหัสนักศึกษา
    if (empty($_POST["student_id"])) {
        $errors["student_id"] = "กรุณากรอกรหัสนักศึกษา";
    } else {
        $student_id = test_input($_POST["student_id"]);
        if (!preg_match("/^[0-9]{10}$/", $student_id)) {
            $errors["student_id"] = "รหัสนักศึกษาต้องเป็นตัวเลข 10 หลัก";
        }
    }

    // 2. ตรวจสอบชื่อ - นามสกุล
    if (empty($_POST["fullname"])) {
        $errors["fullname"] = "กรุณากรอกชื่อ - นามสกุล";
    } else {
        $fullname = test_input($_POST["fullname"]);
        if (mb_strlen($fullname) < 3) {
            $errors["fullname"] = "ชื่อ - นามสกุลต้องมีอย่างน้อย 3 ตัวอักษร";
        }
    }

    // 3. ตรวจสอบอีเมล
    if (empty($_POST["email"])) {
        $errors["email"] = "กรุณากรอกอีเมล";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "รูปแบบอีเมลไม่ถูกต้อง (เช่น name@example.com)";
        }
    }

    // 4. ตรวจสอบเบอร์โทรศัพท์
    if (empty($_POST["phone"])) {
        $errors["phone"] = "กรุณากรอกเบอร์โทรศัพท์มือถือ";
    } else {
        $phone = test_input($_POST["phone"]);
        if (!preg_match("/^0[0-9]{9}$/", $phone)) {
            $errors["phone"] = "เบอร์โทรศัพท์ต้องขึ้นต้นด้วย 0 และมีตัวเลข 10 หลัก";
        }
    }

    // 5. ตรวจสอบวันเกิด
    if (empty($_POST["birthdate"])) {
        $errors["birthdate"] = "กรุณาเลือกวันเดือนปีเกิด";
    } else {
        $birthdate = test_input($_POST["birthdate"]);
        if ($birthdate > date("Y-m-d")) {
            $errors["birthdate"] = "วันเกิดต้องไม่เกินวันที่ปัจจุบัน";
        }
    }

    // 6. ตรวจสอบเพศ
    if (empty($_POST["gender"])) {
        $errors["gender"] = "กรุณาเลือกเพศ";
    } else {
        $gender = test_input($_POST["gender"]);
        $allowedGenders = ["ชาย", "หญิง", "ไม่ระบุ"];
        if (!in_array($gender, $allowedGenders)) {
            $errors["gender"] = "ค่าเพศที่เลือกไม่ถูกต้อง";
        }
    }

    // 7. ตรวจสอบสาขาวิชา
    if (empty($_POST["major"])) {
        $errors["major"] = "กรุณาเลือกสาขาวิชา";
    } else {
        $major = test_input($_POST["major"]);
    }

    // 8. ตรวจสอบทักษะ (Checkbox - ไม่บังคับเลือก แต่กรองค่าทุกตัว)
    if (!empty($_POST["skills"]) && is_array($_POST["skills"])) {
        foreach ($_POST["skills"] as $skill) {
            $skills[] = test_input($skill);
        }
    }

    // 9. หมายเหตุเพิ่มเติม (Textarea)
    if (!empty($_POST["note"])) {
        $note = test_input($_POST["note"]);
    }

    // หากไม่มี Error ใดๆ ให้ถือว่าผ่านการตรวจสอบพร้อมแสดงผล
    if (empty($errors)) {
        $isSubmitted = true;
    }
}
?>

<main class="container mx-auto my-8 px-4 md:px-6 flex-grow max-w-3xl">
    <div class="bg-white border border-slate-300 rounded-xl shadow-sm p-6 md:p-8 text-slate-800">
        <h1 class="text-2xl font-bold text-slate-900 border-b border-slate-200 pb-4 mb-6">
            แบบฟอร์มลงทะเบียนข้อมูลนักศึกษา (8 รายการ)
        </h1>

        <?php if ($isSubmitted): ?>
            <!-- ส่วนแสดงผลลัพธ์เมื่อผ่านการตรวจสอบข้อมูลทั้งหมด -->
            <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-6 space-y-3">
                <div class="flex items-center gap-2 text-emerald-700 font-bold text-lg border-b border-emerald-200 pb-2">
                    <span>บันทึกและตรวจสอบข้อมูลสำเร็จ!</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm pt-2">
                    <p><strong class="text-slate-900">1. รหัสนักศึกษา:</strong> <?php echo $student_id; ?></p>
                    <p><strong class="text-slate-900">2. ชื่อ - นามสกุล:</strong> <?php echo $fullname; ?></p>
                    <p><strong class="text-slate-900">3. อีเมล:</strong> <?php echo $email; ?></p>
                    <p><strong class="text-slate-900">4. เบอร์โทรศัพท์:</strong> <?php echo $phone; ?></p>
                    <p><strong class="text-slate-900">5. วันเดือนปีเกิด:</strong> <?php echo $birthdate; ?></p>
                    <p><strong class="text-slate-900">6. เพศ:</strong> <?php echo $gender; ?></p>
                    <p class="sm:col-span-2"><strong class="text-slate-900">7. สาขาวิชา:</strong> <?php echo $major; ?></p>
                    <p class="sm:col-span-2">
                        <strong class="text-slate-900">8. ทักษะที่สนใจ:</strong> 
                        <?php echo !empty($skills) ? implode(", ", $skills) : "-"; ?>
                    </p>
                    <p class="sm:col-span-2">
                        <strong class="text-slate-900">หมายเหตุเพิ่มเติม:</strong> 
                        <?php echo !empty($note) ? nl2br($note) : "-"; ?>
                    </p>
                </div>

                <div class="pt-4">
                    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" 
                       class="inline-block bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium px-5 py-2.5 rounded-lg transition">
                        &larr; กรอกข้อมูลใหม่
                    </a>
                </div>
            </div>

        <?php else: ?>
            <!-- แจ้งเตือนภาพรวมหากมีช่องที่กรอกไม่ถูกต้อง -->
            <?php if (!empty($errors)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                    <strong>พบข้อผิดพลาดในการกรอกข้อมูล:</strong> กรุณาตรวจสอบช่องที่มีข้อความสีแดงด้านล่าง
                </div>
            <?php endif; ?>

            <!-- แบบฟอร์มรับข้อมูล -->
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" novalidate class="space-y-4">
                
                <!-- รายการที่ 1: รหัสนักศึกษา -->
                <div>
                    <label for="student_id" class="block font-medium mb-1">1. รหัสนักศึกษา <span class="text-red-500">*</span></label>
                    <input type="text" id="student_id" name="student_id" maxlength="10" value="<?php echo $student_id; ?>"
                           placeholder="กรอกตัวเลข 10 หลัก (เช่น 6814421017)"
                           class="w-full border <?php echo isset($errors['student_id']) ? 'border-red-500 bg-red-50' : 'border-slate-300'; ?> rounded-lg px-3 py-2">
                    <?php if (isset($errors['student_id'])): ?>
                        <p class="text-red-600 text-xs mt-1"><?php echo $errors['student_id']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- รายการที่ 2: ชื่อ - นามสกุล -->
                <div>
                    <label for="fullname" class="block font-medium mb-1">2. ชื่อ - นามสกุล <span class="text-red-500">*</span></label>
                    <input type="text" id="fullname" name="fullname" value="<?php echo $fullname; ?>"
                           placeholder="กรอกชื่อและนามสกุล"
                           class="w-full border <?php echo isset($errors['fullname']) ? 'border-red-500 bg-red-50' : 'border-slate-300'; ?> rounded-lg px-3 py-2">
                    <?php if (isset($errors['fullname'])): ?>
                        <p class="text-red-600 text-xs mt-1"><?php echo $errors['fullname']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- รายการที่ 3 & 4: อีเมล และ เบอร์โทรศัพท์ -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block font-medium mb-1">3. อีเมล <span class="text-red-500">*</span></label>
                        <input type="email" id="email" name="email" value="<?php echo $email; ?>"
                               placeholder="example@email.com"
                               class="w-full border <?php echo isset($errors['email']) ? 'border-red-500 bg-red-50' : 'border-slate-300'; ?> rounded-lg px-3 py-2">
                        <?php if (isset($errors['email'])): ?>
                            <p class="text-red-600 text-xs mt-1"><?php echo $errors['email']; ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="phone" class="block font-medium mb-1">4. เบอร์โทรศัพท์มือถือ <span class="text-red-500">*</span></label>
                        <input type="tel" id="phone" name="phone" maxlength="10" value="<?php echo $phone; ?>"
                               placeholder="08XXXXXXXX"
                               class="w-full border <?php echo isset($errors['phone']) ? 'border-red-500 bg-red-50' : 'border-slate-300'; ?> rounded-lg px-3 py-2">
                        <?php if (isset($errors['phone'])): ?>
                            <p class="text-red-600 text-xs mt-1"><?php echo $errors['phone']; ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- รายการที่ 5 & 6: วันเกิด และ เพศ -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="birthdate" class="block font-medium mb-1">5. วันเดือนปีเกิด <span class="text-red-500">*</span></label>
                        <input type="date" id="birthdate" name="birthdate" value="<?php echo $birthdate; ?>"
                               class="w-full border <?php echo isset($errors['birthdate']) ? 'border-red-500 bg-red-50' : 'border-slate-300'; ?> rounded-lg px-3 py-2">
                        <?php if (isset($errors['birthdate'])): ?>
                            <p class="text-red-600 text-xs mt-1"><?php echo $errors['birthdate']; ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <span class="block font-medium mb-1">6. เพศ <span class="text-red-500">*</span></span>
                        <div class="flex items-center gap-4 pt-2">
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

                <!-- รายการที่ 7: สาขาวิชา -->
                <div>
                    <label for="major" class="block font-medium mb-1">7. สาขาวิชา <span class="text-red-500">*</span></label>
                    <select id="major" name="major"
                            class="w-full border <?php echo isset($errors['major']) ? 'border-red-500 bg-red-50' : 'border-slate-300'; ?> rounded-lg px-3 py-2 bg-white">
                        <option value="">-- กรุณาเลือกสาขาวิชา --</option>
                        <option value="เทคโนโลยีสารสนเทศ" <?php echo ($major === "เทคโนโลยีสารสนเทศ") ? "selected" : ""; ?>>เทคโนโลยีสารสนเทศ</option>
                        <option value="วิทยาการคอมพิวเตอร์" <?php echo ($major === "วิทยาการคอมพิวเตอร์") ? "selected" : ""; ?>>วิทยาการคอมพิวเตอร์</option>
                        <option value="วิศวกรรมซอฟต์แวร์" <?php echo ($major === "วิศวกรรมซอฟต์แวร์") ? "selected" : ""; ?>>วิศวกรรมซอฟต์แวร์</option>
                        <option value="เทคโนโลยีมัลติมีเดีย" <?php echo ($major === "เทคโนโลยีมัลติมีเดีย") ? "selected" : ""; ?>>เทคโนโลยีมัลติมีเดีย</option>
                    </select>
                    <?php if (isset($errors['major'])): ?>
                        <p class="text-red-600 text-xs mt-1"><?php echo $errors['major']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- รายการที่ 8: ทักษะที่สนใจ (Checkbox) -->
                <div>
                    <span class="block font-medium mb-1">8. ทักษะที่สนใจ (เลือกได้มากกว่า 1 ข้อ)</span>
                    <div class="flex flex-wrap gap-4 pt-1">
                        <?php
                        $skillOptions = ["HTML / CSS", "JavaScript", "PHP & MySQL", "UI/UX Design"];
                        foreach ($skillOptions as $opt):
                        ?>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                <input type="checkbox" name="skills[]" value="<?php echo $opt; ?>"
                                       <?php echo in_array($opt, $skills) ? "checked" : ""; ?>>
                                <span><?php echo $opt; ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- รายการเพิ่มเติม: หมายเหตุ -->
                <div>
                    <label for="note" class="block font-medium mb-1">หมายเหตุเพิ่มเติม (ถ้ามี)</label>
                    <textarea id="note" name="note" rows="3" placeholder="ระบุข้อความเพิ่มเติม..."
                              class="w-full border border-slate-300 rounded-lg px-3 py-2"><?php echo $note; ?></textarea>
                </div>

                <!-- ปุ่มส่งและล้างข้อมูล -->
                <div class="flex justify-end gap-3 pt-3 border-t border-slate-200">
                    <button type="reset" class="px-5 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
                        ล้างค่า
                    </button>
                    <button type="submit" class="px-6 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 shadow-sm transition">
                        ส่งข้อมูล
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>