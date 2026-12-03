<?php
$pageTitle = "โฮมเพจ (Home) - suphakon";
include 'includes/header.php';
include 'includes/navbar.php';

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$fullname = $email = $phone = $member_type = "";
?>

<main class="container mx-auto my-8 px-6 flex-grow">
    <div class="flex flex-col gap-6">
        <div>
            <h1 class="text-4xl font-bold text-emerald-500 mb-2">ยินดีต้อนรับสู่หน้าแรก</h1>
            <p class="text-lg text-slate-700">ยินดีต้อนรับสู่เว็บไซต์ของ suphakon เป็นพื้นที่สำหรับแสดงผลงานและข้อมูลส่วนตัว</p>
        </div>

        <div class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm max-w-lg text-slate-800">
            <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
                <?php
                $fullname    = test_input($_POST["fullname"] ?? "");
                $email       = test_input($_POST["email"] ?? "");
                $phone       = test_input($_POST["phone"] ?? "");
                $member_type = test_input($_POST["member_type"] ?? "");
                ?>
                <div class="space-y-2">
                    <h2 class="text-xl font-bold text-emerald-600 border-b pb-2 mb-3">ข้อมูลจากฟอร์ม</h2>
                    <p><strong>Fullname :</strong> <?php echo $fullname; ?></p>
                    <p><strong>email :</strong> <?php echo $email; ?></p>
                    <p><strong>phone :</strong> <?php echo $phone; ?></p>
                    <p><strong>member_type :</strong> <?php echo $member_type; ?> บาท</p>

                    <div class="pt-4">
                        <a href="index.php" class="inline-block bg-slate-200 hover:bg-slate-300 text-slate-800 text-sm font-medium px-4 py-2 rounded-lg transition">
                            &larr; กลับไปหน้ากรอกแบบฟอร์ม
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <h2 class="text-xl font-bold text-slate-800 mb-4">แบบฟอร์มสมัครสมาชิกสระว่ายน้ำชลเดชน์</h2>
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="space-y-3">
                    <div>
                        <label for="fullname" class="block font-medium text-slate-700">ชื่อ</label>
                        <input type="text" name="fullname" id="fullname" placeholder="กรอกชื่อสกุล" required
                               class="w-full border border-slate-300 rounded px-3 py-1.5 mt-1">
                    </div>

                    <div>
                        <label for="email" class="block font-medium text-slate-700">อีเมลล์</label>
                        <input type="email" name="email" id="email" placeholder="กรอกเมล" required
                               class="w-full border border-slate-300 rounded px-3 py-1.5 mt-1">
                    </div>

                    <div>
                        <label for="phone" class="block font-medium text-slate-700">โทรศัพท์</label>
                        <input type="tel" name="phone" id="phone" placeholder="กรอกเบอร์โทรศัพท์" required
                               class="w-full border border-slate-300 rounded px-3 py-1.5 mt-1">
                    </div>

                    <div class="pt-1">
                        <label class="block font-medium text-slate-700 mb-1">ประเภทสมาชิก</label>
                        <div class="space-y-1">
                            <div>
                                <input type="radio" name="member_type" id="member_normal" value="2000" checked>
                                <label for="member_normal">ประเภทสมาชิกปกติ ปีละ 2,000 บาท</label>
                            </div>
                            <div>
                                <input type="radio" name="member_type" id="member_premium" value="10000">
                                <label for="member_premium">ประเภทสมาชิกพรีเมียม ปีละ 10,000 บาท</label>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <input type="submit" value="Register"
                               class="bg-emerald-500 hover:bg-emerald-600 text-white font-medium px-5 py-2 rounded-lg cursor-pointer">
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
include 'includes/footer.php';
?>