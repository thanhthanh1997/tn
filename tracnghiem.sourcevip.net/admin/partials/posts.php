<?php require __DIR__ . '/../auth.php'; ?>
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Quản lý Bài viết</h2>
        <button id="add-post-btn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">Soạn bài viết mới</button>
    </div>

    <div id="post-form-container" class="hidden bg-white p-6 rounded-lg shadow-md border">
        <h3 id="post-form-title" class="text-xl font-bold mb-4">Soạn bài viết mới</h3>
        <form id="post-form" class="space-y-4">
            <input type="hidden" name="post_id" id="post-id">
            <div>
                <label for="post-title" class="block text-sm font-medium text-gray-700">Tiêu đề</label>
                <input type="text" name="post_title" id="post-title" required class="mt-1 w-full p-2 border rounded-md">
            </div>
            <div>
                <label for="post-name" class="block text-sm font-medium text-gray-700">Slug (URL thân thiện)</label>
                <input type="text" name="post_name" id="post-name" required class="mt-1 w-full p-2 border rounded-md bg-gray-100">
            </div>
            <div>
                <label for="post-excerpt" class="block text-sm font-medium text-gray-700">Đoạn trích ngắn</label>
                <textarea name="post_excerpt" id="post-excerpt" rows="2" class="mt-1 w-full p-2 border rounded-md"></textarea>
            </div>
            <div>
                <label for="post-image-url" class="block text-sm font-medium text-gray-700">URL Hình ảnh</label>
                <input type="url" name="post_image_url" id="post-image-url" class="mt-1 w-full p-2 border rounded-md">
            </div>
            <div>
                <label for="post-content" class="block text-sm font-medium text-gray-700">Nội dung</label>
                <textarea name="post_content" id="post-content" rows="10" class="mt-1 w-full p-2 border rounded-md"></textarea>
            </div>
            <div class="flex gap-4">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg">Lưu bài viết</button>
                <button type="button" id="cancel-post-btn" class="bg-gray-300 px-4 py-2 rounded-lg">Hủy</button>
            </div>
        </form>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Tiêu đề</th>
                    <th class="p-3 text-left">Ngày đăng</th>
                    <th class="p-3 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody id="posts-tbody" class="divide-y"></tbody>
        </table>
    </div>
</div>