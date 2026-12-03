<?php
$pageTitle = "หน้าแรก - MyWebsite";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="container mx-auto my-8 px-6 flex-grow">
    <div class="flex flex-col gap-4">
        <h1 class="text-4xl font-bold text-emerald-500">ยินดีต้อนรับสู่หน้าแรก</h1>

        <div class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm max-w-lg space-y-2 text-slate-800">
            <h2 class="text-xl font-bold border-b pb-2 mb-3">แบบฟอร์มสมัครสมาชิกสระว่ายน้ำชลเดชน์</h2>
            <?php
            $fullname = $_REQUEST['fullname'] ?? '-';
            $email = $_REQUEST['email'] ?? '-';
            $phone = $_REQUEST['phone'] ?? '-';
            $memberType = $_REQUEST['member-type'] ?? '-';

            echo "<p><strong>Fullname :</strong> $fullname</p>";
            echo "<p><strong>Email :</strong> $email</p>";
            echo "<p><strong>Phone :</strong> $phone</p>";
            echo "<p><strong>Member Type (ราคา) :</strong> $memberType บาท</p>";
            ?>
            
            <div class="pt-4">
                <a href="index.php" class="text-sm text-blue-600 underline hover:text-blue-800">&larr; กลับไปหน้ากรอกแบบฟอร์ม</a>
            </div>
        </div>
    </div>
</main>

<?php
include 'includes/footer.php';
?>