<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการสมาชิก | 67703223</title>
    
    <!-- ฟอนต์ Sarabun เพื่อความอ่านง่ายและเป็นทางการ -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Sarabun', sans-serif; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .custom-shadow {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 min-h-screen">

    <!-- แถบด้านบน (Header) -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center text-white shadow-indigo-200 shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-800 leading-tight">Member Portal</h1>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-widest">ICT24467 | 67703223</p>
                </div>
            </div>
            <button onclick="openAddModal()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg font-semibold transition-all flex items-center gap-2 shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                เพิ่มสมาชิก
            </button>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-10 px-6">
        <!-- การ์ดตารางข้อมูล -->
        <div class="bg-white rounded-2xl custom-shadow border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h2 class="text-lg font-bold text-slate-700 flex items-center gap-2">
                    <span class="w-2 h-6 bg-indigo-500 rounded-full"></span>
                    รายชื่อสมาชิกในระบบ
                </h2>
                <span class="text-sm font-medium text-slate-500">ข้อมูลล่าสุดวันนี้</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-slate-500 text-sm font-semibold border-b border-slate-100">
                            <th class="py-5 px-8">รหัสสมาชิก</th>
                            <th class="py-5 px-8">ชื่อ-นามสกุล</th>
                            <th class="py-5 px-8">คณะ</th>
                            <th class="py-5 px-8 text-right">ดำเนินการ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM members ORDER BY id DESC");
                        if ($stmt->rowCount() > 0) {
                            while ($row = $stmt->fetch()) {
                                $safeData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                                echo "<tr class='hover:bg-slate-50/80 transition-all group'>
                                    <td class='py-5 px-8 font-medium text-slate-700'>{$row['member_id']}</td>
                                    <td class='py-5 px-8 text-slate-600 font-medium'>{$row['fullname']}</td>
                                    <td class='py-5 px-8 text-slate-500'>
                                        <span class='bg-slate-100 px-3 py-1 rounded-full text-xs font-semibold text-slate-600'>
                                            {$row['faculty']}
                                        </span>
                                    </td>
                                    <td class='py-5 px-8 text-right space-x-1 opacity-80 group-hover:opacity-100 transition-opacity'>
                                        <button onclick='openEditModal($safeData)' class='text-indigo-600 hover:bg-indigo-50 px-3 py-2 rounded-md transition-colors text-sm font-bold uppercase'>แก้ไข</button>
                                        <button onclick='deleteMember({$row['id']})' class='text-rose-600 hover:bg-rose-50 px-3 py-2 rounded-md transition-colors text-sm font-bold uppercase'>ลบ</button>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='py-20 text-center text-slate-400 font-medium'>ไม่พบข้อมูลสมาชิกในระบบ</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Modal จัดการข้อมูล -->
    <div id="memberModal" class="fixed inset-0 bg-slate-900/40 hidden items-center justify-center z-50 backdrop-blur-sm p-4 transition-all duration-300">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden transform transition-all">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 id="modalTitle" class="text-xl font-bold text-slate-800">จัดการสมาชิก</h3>
                <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 bg-white border border-slate-200 rounded-full p-1.5 transition-colors shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
            
            <form id="memberForm" class="p-8 space-y-6">
                <input type="hidden" name="id" id="edit_id">
                <input type="hidden" name="action" id="form_action" value="add">
                
                <div class="space-y-1">
                    <label class="block text-sm font-bold text-slate-700">รหัสนักศึกษา/บุคลากร</label>
                    <input type="text" name="member_id" id="member_id" class="w-full bg-slate-50 border border-slate-200 p-3 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all placeholder:text-slate-400" placeholder="ระบุรหัสสมาชิก..." required>
                </div>
                
                <div class="space-y-1">
                    <label class="block text-sm font-bold text-slate-700">ชื่อ-นามสกุล</label>
                    <input type="text" name="fullname" id="fullname" class="w-full bg-slate-50 border border-slate-200 p-3 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all placeholder:text-slate-400" placeholder="ชื่อ และ นามสกุล..." required>
                </div>
                
                <div class="space-y-1">
                    <label class="block text-sm font-bold text-slate-700">คณะต้นสังกัด</label>
                    <input type="text" name="faculty" id="faculty" class="w-full bg-slate-50 border border-slate-200 p-3 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:bg-white outline-none transition-all placeholder:text-slate-400" placeholder="ระบุชื่อคณะ..." required>
                </div>
                
                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold py-3.5 rounded-xl transition-colors">ยกเลิก</button>
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl transition-all shadow-lg shadow-indigo-100 active:scale-95">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            $('#modalTitle').text('เพิ่มสมาชิกใหม่');
            $('#form_action').val('add');
            $('#memberForm')[0].reset();
            $('#edit_id').val('');
            $('#memberModal').removeClass('hidden').addClass('flex');
        }

        function openEditModal(data) {
            $('#modalTitle').text('แก้ไขข้อมูลสมาชิก');
            $('#form_action').val('update');
            $('#edit_id').val(data.id);
            $('#member_id').val(data.member_id);
            $('#fullname').val(data.fullname);
            $('#faculty').val(data.faculty);
            $('#memberModal').removeClass('hidden').addClass('flex');
        }

        function closeModal() {
            $('#memberModal').addClass('hidden').removeClass('flex');
        }

        // การบันทึกข้อมูลแบบ AJAX
        $('#memberForm').submit(function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'กำลังบันทึก...',
                didOpen: () => { Swal.showLoading(); }
            });

            $.ajax({
                url: 'action/member_action.php',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(res) {
                    if(res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'เรียบร้อย!',
                            text: res.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => location.reload());
                    } else {
                        Swal.fire('Error!', res.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้', 'error');
                }
            });
        });

        // การลบข้อมูลสมาชิก
        function deleteMember(id) {
            Swal.fire({
                title: 'คุณแน่ใจหรือไม่?',
                text: "หากลบแล้วข้อมูลสมาชิกรายนี้จะหายไปจากระบบทันที!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'ใช่, ฉันต้องการลบ',
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post('action/member_action.php', {id: id, action: 'delete'}, function(res) {
                        if(res.status === 'success') {
                            Swal.fire('ลบสำเร็จ!', '', 'success').then(() => location.reload());
                        } else {
                            Swal.fire('Error!', res.message, 'error');
                        }
                    }, 'json');
                }
            });
        }
    </script>
</body>
</html>