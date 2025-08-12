<?php require __DIR__ . '/../auth.php'; ?>
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <h2 class="text-2xl font-bold text-gray-800">Quản lý Thành viên</h2>
        <button id="add-user-btn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition-transform transform hover:scale-105">
            ➕ Thêm thành viên mới
        </button>
    </div>
    
    <div class="my-4">
        <label for="user-search-input" class="sr-only">Tìm kiếm</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="search" id="user-search-input" placeholder="Tìm theo ID, Email, hoặc Tên..." class="w-full p-3 pl-10 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition-shadow">
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left text-sm font-semibold text-gray-600 uppercase">ID</th>
                        <th class="p-3 text-left text-sm font-semibold text-gray-600 uppercase">Tên hiển thị</th>
                        <th class="p-3 text-left text-sm font-semibold text-gray-600 uppercase">Email</th>
                        <th class="p-3 text-center text-sm font-semibold text-gray-600 uppercase">Vai trò</th>
                        <th class="p-3 text-center text-sm font-semibold text-gray-600 uppercase">Hành động</th>
                    </tr>
                </thead>
                <tbody id="users-tbody" class="divide-y divide-gray-200">
                    </tbody>
            </table>
        </div>
    </div>
</div>

<div id="user-modal" class="fixed inset-0 bg-black bg-opacity-50 z-30 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-lg shadow-2xl w-full max-w-md">
        <form id="user-form" class="flex flex-col">
            <div class="p-6 border-b">
                <h3 id="user-modal-title" class="text-xl font-bold text-gray-800">Thêm thành viên mới</h3>
            </div>
            <div class="p-6 space-y-4">
                <input type="hidden" id="user-id" name="userId">
                <div>
                    <label for="display-name" class="block text-sm font-medium text-gray-700 mb-1">Tên hiển thị</label>
                    <input type="text" id="display-name" name="display_name" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu</label>
                    <input type="password" id="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Để trống nếu không muốn thay đổi mật khẩu.</p>
                </div>
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Vai trò</label>
                    <select id="role" name="role" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="p-4 bg-gray-50 border-t flex justify-end gap-3">
                <button type="button" id="cancel-user-btn" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Hủy</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Lưu lại</button>
            </div>
        </form>
    </div>
</div>

<div id="password-modal" class="fixed inset-0 bg-black bg-opacity-50 z-40 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-lg shadow-2xl w-full max-w-sm">
        <form id="password-form" class="flex flex-col">
            <div class="p-6 border-b">
                <h3 id="password-modal-title" class="text-xl font-bold text-gray-800">Đổi mật khẩu</h3>
            </div>
            <div class="p-6 space-y-4">
                <input type="hidden" id="password-user-id" name="userId">
                <p class="text-sm text-gray-600">Đang thay đổi mật khẩu cho: <strong id="password-modal-user-email" class="text-gray-800"></strong></p>
                
                <div>
                    <label for="new-password" class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu mới</label>
                    <input type="password" id="new-password" name="newPassword" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                </div>
            </div>
            <div class="p-4 bg-gray-50 border-t flex justify-end gap-3">
                <button type="button" id="cancel-password-btn" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Hủy</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Lưu mật khẩu</button>
            </div>
        </form>
    </div>
</div>