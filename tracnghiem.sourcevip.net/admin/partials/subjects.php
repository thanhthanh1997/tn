<?php require __DIR__ . '/../auth.php'; ?>
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Quản lý Môn học</h2>
        <button onclick="openSubjectModal('add')" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">Thêm môn học mới</button>
    </div>
    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 text-left text-sm font-semibold text-gray-600">ID</th>
                    <th class="p-3 text-left text-sm font-semibold text-gray-600">Tên môn học</th>
                    <th class="p-3 text-left text-sm font-semibold text-gray-600">Slug</th>
                    <th class="p-3 text-center text-sm font-semibold text-gray-600">Hành động</th>
                </tr>
            </thead>
            <tbody id="subjects-tbody" class="divide-y"></tbody>
        </table>
    </div>
</div>

<div id="subject-modal" class="fixed inset-0 bg-black bg-opacity-50 z-30 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-lg shadow-2xl w-full max-w-md">
        <form id="subject-form" class="flex flex-col">
            <h3 id="subject-modal-title" class="p-6 border-b text-xl font-bold">Thêm môn học</h3>
            <div class="p-6 space-y-4">
                <input type="hidden" id="subject-id" name="id">
                <div>
                    <label for="subject-name" class="block text-sm font-medium text-gray-700 mb-1">Tên môn học</label>
                    <input type="text" id="subject-name" name="name" class="w-full px-3 py-2 border rounded-md" required>
                </div>
                <div>
                    <label for="subject-slug" class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                    <input type="text" id="subject-slug" name="slug" class="w-full px-3 py-2 border rounded-md" required>
                </div>
                 <div>
                    <label for="subject-description" class="block text-sm font-medium text-gray-700 mb-1">Mô tả</label>
                    <textarea id="subject-description" name="description" rows="3" class="w-full px-3 py-2 border rounded-md"></textarea>
                </div>
                 <div>
                    <label for="subject-color" class="block text-sm font-medium text-gray-700 mb-1">Mã màu (ví dụ: blue-600)</label>
                    <input type="text" id="subject-color" name="color" class="w-full px-3 py-2 border rounded-md">
                </div>
            </div>
            <div class="p-4 bg-gray-50 border-t flex justify-end gap-3">
                <button type="button" onclick="closeSubjectModal()" class="px-4 py-2 bg-gray-200 rounded-md">Hủy</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Lưu</button>
            </div>
        </form>
    </div>
</div>