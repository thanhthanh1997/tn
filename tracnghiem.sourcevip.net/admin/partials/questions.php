<?php require __DIR__ . '/../auth.php'; ?>
<div class="bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Quản lý Câu hỏi</h1>
    
    <button id="add-question-btn" class="bg-blue-600 text-white px-4 py-2 rounded-lg mb-6 hover:bg-blue-700 transition-colors">Thêm câu hỏi mới</button>

    <div id="question-form-container" class="hidden mb-8 p-6 bg-gray-50 rounded-lg border border-gray-200">
        <h2 id="form-title" class="text-2xl font-semibold mb-4">Thêm câu hỏi mới</h2>
        <form id="question-form" class="space-y-4">
            <input type="hidden" id="question-id" name="id">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="subject-id" class="block text-sm font-medium text-gray-700">Môn học</label>
                    <select id="subject-id" name="subject_id" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm"></select>
                </div>
                <div>
                    <label for="class" class="block text-sm font-medium text-gray-700">Lớp</label>
                    <select id="class" name="class" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
                        <option value="10">Lớp 10</option>
                        <option value="11">Lớp 11</option>
                        <option value="12">Lớp 12</option>
                        <option value="all">Tất cả</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="question-text" class="block text-sm font-medium text-gray-700">Nội dung câu hỏi</label>
                <textarea id="question-text" name="Question" required rows="3" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="option-a" class="block text-sm font-medium text-gray-700">Lựa chọn A</label>
                    <input type="text" id="option-a" name="OptionA" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label for="option-b" class="block text-sm font-medium text-gray-700">Lựa chọn B</label>
                    <input type="text" id="option-b" name="OptionB" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label for="option-c" class="block text-sm font-medium text-gray-700">Lựa chọn C</label>
                    <input type="text" id="option-c" name="OptionC" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label for="option-d" class="block text-sm font-medium text-gray-700">Lựa chọn D</label>
                    <input type="text" id="option-d" name="OptionD" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
                </div>
            </div>

            <div>
                <label for="correct-answer" class="block text-sm font-medium text-gray-700">Đáp án đúng</label>
                <select id="correct-answer" name="CorrectAnswer" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm">
                    <option value="OptionA">Lựa chọn A</option>
                    <option value="OptionB">Lựa chọn B</option>
                    <option value="OptionC">Lựa chọn C</option>
                    <option value="OptionD">Lựa chọn D</option>
                </select>
            </div>

            <div>
                <label for="note" class="block text-sm font-medium text-gray-700">Giải thích (Không bắt buộc)</label>
                <textarea id="note" name="Note" rows="2" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm"></textarea>
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">Lưu lại</button>
                <button type="button" id="cancel-edit-btn" class="bg-gray-300 px-6 py-2 rounded-lg hover:bg-gray-400">Hủy</button>
            </div>
        </form>
    </div>
    
    <div class="flex flex-col sm:flex-row gap-4 mb-6">
        <div class="flex-grow">
            <label for="search-input" class="sr-only">Tìm kiếm câu hỏi</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="search" id="search-input" placeholder="Tìm theo nội dung câu hỏi..." class="w-full p-2 pl-10 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
        </div>

        <div class="w-full sm:w-64">
            <label for="subject-filter-select" class="sr-only">Lọc theo môn học</label>
            <select id="subject-filter-select" class="w-full p-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <option value="0">-- Lọc theo môn học --</option>
                </select>
        </div>
    </div>
    <div class="overflow-x-auto border border-gray-200 rounded-lg">
        <table id="questions-table" class="min-w-full bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 text-sm font-semibold tracking-wide text-left">ID</th>
                    <th class="p-3 text-sm font-semibold tracking-wide text-left">Câu hỏi</th>
                    <th class="p-3 text-sm font-semibold tracking-wide text-left">Môn học</th>
                    <th class="p-3 text-sm font-semibold tracking-wide text-center">Hành động</th>
                </tr>
            </thead>
            <tbody id="questions-tbody" class="divide-y divide-gray-200">
                </tbody>
        </table>
    </div>
    
    <div id="pagination-container" class="flex justify-center items-center mt-6 space-x-2">
        </div>
    </div>
