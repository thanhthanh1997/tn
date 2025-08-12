<?php require 'auth.php'; // Luôn kiểm tra quyền admin đầu tiên ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Quản trị</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tiny.cloud/1/1t5zmbj3erpgvozgaj0nrgxbz0hj37u4we57zcvi6j4sk29u/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <style>
        /* Style cho tab được chọn */
        .tab-button.active {
            border-bottom-color: #3b82f6; /* blue-600 */
            color: #1e40af; /* blue-800 */
            font-weight: 600;
        }
    </style> 
</head>
<body class="bg-gray-100">

    <div class="relative min-h-screen md:flex">
        <!-- Overlay cho menu mobile -->
        <div id="mobile-menu-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-10 hidden md:hidden"></div>

        <!-- Bắt đầu: Thanh menu bên trái (Sidebar) -->
        <div id="admin-sidebar" class="w-64 bg-white shadow-md fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-300 ease-in-out z-20">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-blue-700">Admin Panel</h1>
                <p class="text-sm text-gray-500 mt-1">Xin chào, <?php echo htmlspecialchars($_SESSION['displayName'] ?? 'ID: ' . $_SESSION['userId']); ?>!</p>
            </div>
            <nav class="mt-4">
                <button data-page="dashboard" class="tab-button w-full text-left px-6 py-3 text-gray-600 hover:bg-gray-50 border-l-4 border-transparent transition-colors">
                    Bảng điều khiển
                </button>
                <button data-page="questions" class="tab-button w-full text-left px-6 py-3 text-gray-600 hover:bg-gray-50 border-l-4 border-transparent transition-colors">
                    Quản lý Câu hỏi
                </button>
                <button data-page="subjects" class="tab-button w-full text-left px-6 py-3 text-gray-600 hover:bg-gray-50 border-l-4 border-transparent transition-colors">
                    Quản lý Môn học
                </button>
                <button data-page="posts" class="tab-button w-full text-left px-6 py-3 text-gray-600 hover:bg-gray-50 border-l-4 border-transparent transition-colors">
                    Quản lý Bài viết
                </button>
                <button data-page="users" class="tab-button w-full text-left px-6 py-3 text-gray-600 hover:bg-gray-50 border-l-4 border-transparent transition-colors">
                    Quản lý Thành viên
                </button>
                <a href="/" class="block w-full text-left px-6 py-3 mt-4 text-gray-600 hover:bg-gray-50 border-l-4 border-transparent transition-colors">
                    Quay lại trang chủ
                </a>
            </nav>
        </div>
        <!-- Kết thúc: Sidebar -->

        <!-- Bắt đầu: Vùng nội dung chính -->
        <div class="flex-1 flex flex-col">
            <!-- Header của vùng nội dung (chứa nút menu mobile) -->
            <header class="bg-white shadow-sm p-4 md:hidden">
                <button id="mobile-menu-button" class="text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </header>
            
            <!-- Nội dung được tải động -->
            <main id="main-content" class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto">
                <!-- Nội dung từ các tệp partial sẽ được tải vào đây -->
            </main>
        </div>
        <!-- Kết thúc: Vùng nội dung chính -->
    </div>

    <script>
 //================================================================================
// SCRIPT HOÀN CHỈNH CHO TRANG ADMIN (ĐÃ SỬA LỖI VÀ TỔ CHỨC LẠI)
//================================================================================

// Bọc toàn bộ code trong 'DOMContentLoaded' để đảm bảo tất cả HTML đã sẵn sàng
document.addEventListener('DOMContentLoaded', () => {

    // --- LẤY CÁC PHẦN TỬ DOM CỐ ĐỊNH CỦA TRANG ---
    const mainContent = document.getElementById('main-content');
    const sidebar = document.getElementById('admin-sidebar');
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
    const tabButtons = document.querySelectorAll('.tab-button');


    //----------------------------------------------------------------
    // VÙNG ĐỊNH NGHĨA CÁC HÀM XỬ LÝ CHÍNH
    //----------------------------------------------------------------

    /**
     * Tải nội dung từ file partial (ví dụ: questions.php) và hiển thị
     * @param {string} page Tên của file partial (không có .php)
     */
    window.loadContent = async (page) => {
        // Cập nhật giao diện cho tab đang được chọn
        updateActiveTab(page);

        // Hiển thị trạng thái đang tải
        mainContent.innerHTML = '<div class="text-center p-16 text-gray-500">Đang tải...</div>';
        
        try {
            const response = await fetch(`/admin/partials/${page}.php`);
            if (!response.ok) {
                throw new Error(`Không thể tải file: ${response.statusText}`);
            }
            mainContent.innerHTML = await response.text();
            
            // Sau khi tải HTML xong, gọi hàm khởi tạo JS tương ứng cho trang đó.
            // Chuỗi if...else if này phải liền mạch và đúng cú pháp.
            if (page === 'dashboard' && typeof initializeDashboard === 'function') {
                initializeDashboard();
            } 
            else if (page === 'questions' && typeof initializeQuestionManagement === 'function') {
                initializeQuestionManagement();
            }
            else if (page === 'subjects' && typeof initializeSubjectManagement === 'function') {
                initializeSubjectManagement();
            }
            else if (page === 'posts' && typeof initializePostManagement === 'function') {
                initializePostManagement();
            }
            else if (page === 'users' && typeof initializeUserManagement === 'function') {
                initializeUserManagement();
            }

        } catch (error) {
            mainContent.innerHTML = `<div class="text-center p-16 text-red-500">Lỗi: ${error.message}</div>`;
        }

        // Luôn ẩn menu mobile sau khi chọn một mục
        sidebar.classList.add('-translate-x-full');
        mobileMenuOverlay.classList.add('hidden');
    };

    /**
     * Cập nhật giao diện (CSS class) cho nút menu đang được chọn
     * @param {string} page Tên của trang đang được chọn
     */
    function updateActiveTab(page) {
        tabButtons.forEach(button => {
            if (button.dataset.page === page) {
                button.classList.add('active', 'border-blue-600', 'text-blue-700');
                button.classList.remove('border-transparent');
            } else {
                button.classList.remove('active', 'border-blue-600', 'text-blue-700');
                button.classList.add('border-transparent');
            }
        });
    }

    /**
     * Hàm bật/tắt menu trên di động
     */
    function toggleMobileMenu() {
        sidebar.classList.toggle('-translate-x-full');
        mobileMenuOverlay.classList.toggle('hidden');
    }


    //----------------------------------------------------------------
    // VÙNG CÁC HÀM DÀNH RIÊNG CHO "QUẢN LÝ CÂU HỎI"
    // (Toàn bộ các hàm cho trang Question giữ nguyên như trong file của bạn)
    //----------------------------------------------------------------

    // Chú thích: Hàm này được gọi động bởi hàm loadContent(), nên nó phải được định nghĩa ở đây.
    async function initializeQuestionManagement() {
        const questionsTbody = document.getElementById('questions-tbody');
        const searchInput = document.getElementById('search-input');
        const subjectFilter = document.getElementById('subject-filter-select');
        const paginationContainer = document.getElementById('pagination-container');
        const formContainer = document.getElementById('question-form-container');
        const questionForm = document.getElementById('question-form');
        const formTitle = document.getElementById('form-title');

        let currentPage = 1;
        let debounceTimer;

        window.fetchQuestions = async (page = 1) => {
            currentPage = page;
            const searchTerm = searchInput.value.trim();
            const subjectId = subjectFilter.value;

            questionsTbody.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-gray-500">Đang tải câu hỏi...</td></tr>';

            try {
                const apiUrl = `/api/index.php?action=getAdminQuestions&page=${page}&search=${encodeURIComponent(searchTerm)}&subject_id=${subjectId}`;
                const response = await fetch(apiUrl);
                const result = await response.json();

                questionsTbody.innerHTML = '';
                if (result.success && result.questions.length > 0) {
                    result.questions.forEach(q => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="p-3 border-b text-center">${q.id}</td>
                            <td class="p-3 border-b text-gray-800">${q.Question}</td>
                            <td class="p-3 border-b text-gray-600">${q.subjectName}</td>
                            <td class="p-3 border-b text-center space-x-3">
                                <button onclick="editQuestion(${q.id})" class="text-blue-600 hover:text-blue-800 font-medium">Sửa</button>
                                <button onclick="deleteQuestion(${q.id})" class="text-red-600 hover:text-red-800 font-medium">Xóa</button>
                            </td>
                        `;
                        questionsTbody.appendChild(row);
                    });
                } else {
                    questionsTbody.innerHTML = `<tr><td colspan="4" class="p-4 text-center text-gray-500">${result.message || 'Không có câu hỏi nào phù hợp.'}</td></tr>`;
                }
                renderPagination(result.totalPages, result.currentPage);
            } catch (error) {
                console.error('Lỗi khi tải câu hỏi:', error);
                questionsTbody.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-red-500">Không thể tải dữ liệu. Vui lòng thử lại.</td></tr>';
            }
        }

        function renderPagination(totalPages, activePage) {
            paginationContainer.innerHTML = '';
            if (totalPages <= 1) return;

            for (let i = 1; i <= totalPages; i++) {
                const pageButton = document.createElement('button');
                pageButton.textContent = i;
                pageButton.className = `px-4 py-2 text-sm font-medium rounded-md border transition-colors ${activePage === i ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 hover:bg-gray-100'}`;
                pageButton.onclick = () => fetchQuestions(i);
                paginationContainer.appendChild(pageButton);
            }
        }
        
        async function populateSubjectsDropdown() {
             try {
                const response = await fetch(`/api/index.php?action=getSubjectsList`);
                const result = await response.json();
                if (result.success) {
                    const subjectSelectForm = document.getElementById('subject-id');
                    subjectSelectForm.innerHTML = '';
                    result.subjects.forEach(subject => {
                        const option = document.createElement('option');
                        option.value = subject.id;
                        option.textContent = subject.name;
                        // Clone node để không phải query lại
                        subjectFilter.appendChild(option.cloneNode(true));
                        subjectSelectForm.appendChild(option);
                    });
                }
            } catch (error) {
                console.error("Lỗi khi tải danh sách môn học:", error);
            }
        }

        searchInput.addEventListener('keyup', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => fetchQuestions(1), 500);
        });

        subjectFilter.addEventListener('change', () => fetchQuestions(1));
        
        document.getElementById('add-question-btn').addEventListener('click', () => {
            formContainer.classList.remove('hidden');
            formTitle.textContent = 'Thêm câu hỏi mới';
            questionForm.reset();
            document.getElementById('question-id').value = '';
        });

        document.getElementById('cancel-edit-btn').addEventListener('click', () => {
            formContainer.classList.add('hidden');
        });

        questionForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(questionForm);
            try {
                const response = await fetch('/api/index.php?action=saveQuestion', { method: 'POST', body: formData });
                const result = await response.json();
                if (result.success) {
                    alert('Lưu câu hỏi thành công!');
                    formContainer.classList.add('hidden');
                    fetchQuestions(currentPage);
                } else {
                    alert('Lỗi: ' + result.message);
                }
            } catch (error) {
                alert('Lỗi kết nối khi lưu.');
            }
        });

        await populateSubjectsDropdown();
        fetchQuestions();
    }
    
    // Các hàm được gọi từ HTML (onclick) phải được gắn vào đối tượng window
    window.editQuestion = async function(id) {
        // Renamed from showEditForm to editQuestion to match the new button call
        const formContainer = document.getElementById('question-form-container');
        formContainer.classList.remove('hidden');
        document.getElementById('form-title').textContent = 'Chỉnh sửa câu hỏi';
        const form = document.getElementById('question-form');
        form.reset();

        try {
            const response = await fetch(`/api/index.php?action=getQuestionDetails&id=${id}`);
            const result = await response.json();
            if (result.success && result.question) {
                const q = result.question;
                document.getElementById('question-id').value = q.id;
                document.getElementById('subject-id').value = q.subject_id;
                document.getElementById('class').value = q.class;
                document.getElementById('question-text').value = q.Question;
                document.getElementById('option-a').value = q.OptionA;
                document.getElementById('option-b').value = q.OptionB;
                document.getElementById('option-c').value = q.OptionC;
                document.getElementById('option-d').value = q.OptionD;
                document.getElementById('correct-answer').value = q.CorrectAnswer;
                document.getElementById('note').value = q.Note;
            } else {
                alert(result.message || 'Không tìm thấy câu hỏi.');
            }
        } catch (error) {
            alert('Lỗi khi tải chi tiết câu hỏi.');
        }
    };
    
    window.deleteQuestion = async function(id) {
        if (!confirm(`Bạn có chắc chắn muốn xóa câu hỏi ID: ${id}?`)) return;
        try {
            const formData = new FormData();
            formData.append('id', id);
            const response = await fetch('/api/index.php?action=deleteQuestion', { method: 'POST', body: formData });
            const result = await response.json();
            if (result.success) {
                alert('Xóa thành công!');
                fetchQuestions(currentPage); // Tải lại trang hiện tại
            } else {
                alert('Lỗi: ' + (result.message || 'Không thể xóa.'));
            }
        } catch (error) {
            alert('Lỗi kết nối khi xóa.');
        }
    };
    
    
    //================================================================
    // VÙNG CÁC HÀM DÀNH RIÊNG CHO "QUẢN LÝ THÀNH VIÊN"
    //================================================================
    function initializeUserManagement() {
    // Lấy các phần tử DOM của trang users
    const usersTbody = document.getElementById('users-tbody');
    const userModal = document.getElementById('user-modal');
    const userForm = document.getElementById('user-form');
    const addUserBtn = document.getElementById('add-user-btn');
    const cancelUserBtn = document.getElementById('cancel-user-btn');
    const userSearchInput = document.getElementById('user-search-input'); // Lấy ô tìm kiếm
    let debounceTimer; // Biến cho việc debounce

    // Hàm gọi API để lấy danh sách user
    window.fetchUsers = async () => {
        usersTbody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-gray-500">Đang tải...</td></tr>';
        
        const searchTerm = userSearchInput.value.trim();
        const apiUrl = `/api/index.php?action=adminGetAllUsers&search=${encodeURIComponent(searchTerm)}`;

        try {
            const response = await fetch(apiUrl);
            const result = await response.json();
            usersTbody.innerHTML = '';
            if (result.success && result.users.length > 0) {
                result.users.forEach(user => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="p-3 border-b text-center font-mono text-sm">${user.ID}</td>
                        <td class="p-3 border-b font-medium text-gray-800">${user.display_name}</td>
                        <td class="p-3 border-b text-gray-600">${user.user_email}</td>
                        <td class="p-3 border-b text-center">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full ${user.role === 'admin' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-700'}">${user.role}</span>
                        </td>
                        <td class="p-3 border-b text-center space-x-3 whitespace-nowrap">
                            <button onclick="editUser('${user.ID}', '${user.display_name}', '${user.user_email}', '${user.role}')" class="text-blue-600 hover:text-blue-800 font-medium">Sửa</button>
                            <button onclick="openPasswordModal(${user.ID}, '${user.user_email}')" class="text-purple-600 hover:text-purple-800 font-medium">Đổi MK</button>
                            <button onclick="deleteUser(${user.ID})" class="text-red-600 hover:text-red-800 font-medium">Xóa</button>
                        </td>
                    `;
                    usersTbody.appendChild(row);
                });
            } else {
                usersTbody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-gray-500">Không tìm thấy thành viên nào.</td></tr>';
            }
        } catch (error) {
             usersTbody.innerHTML = '<tr><td colspan="5" class="p-4 text-center text-red-500">Lỗi tải dữ liệu.</td></tr>';
        }
    };

    // Gắn sự kiện 'keyup' cho ô tìm kiếm với debounce
    userSearchInput.addEventListener('keyup', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            fetchUsers();
        }, 500); // Chờ 500ms sau khi người dùng ngừng gõ rồi mới tìm kiếm
    });

    // Các hàm và sự kiện khác giữ nguyên
    window.openUserModal = (mode = 'add', data = {}) => {
        userForm.reset();
        const title = document.getElementById('user-modal-title');
        if (mode === 'edit') {
            title.textContent = 'Chỉnh sửa thành viên';
            document.getElementById('user-id').value = data.id;
            document.getElementById('display-name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('role').value = data.role;
        } else {
            title.textContent = 'Thêm thành viên mới';
            document.getElementById('user-id').value = '';
        }
        userModal.classList.remove('hidden');
    };
    window.closeUserModal = () => userModal.classList.add('hidden');
    addUserBtn.addEventListener('click', () => openUserModal('add'));
    cancelUserBtn.addEventListener('click', closeUserModal);
    userForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(userForm);
        const userId = formData.get('userId');
        const action = userId ? 'adminUpdateUser' : 'adminCreateUser';
        formData.append('action', action);
        if (userId && !formData.get('password')) formData.delete('password');
        try {
            const response = await fetch('/api/index.php', { method: 'POST', body: formData });
            const result = await response.json();
            if (result.success) {
                alert(result.message || 'Lưu thành công!');
                closeUserModal();
                fetchUsers();
            } else {
                alert('Lỗi: ' + result.message);
            }
        } catch (error) {
            alert('Lỗi kết nối.');
        }
    });

    const passwordModal = document.getElementById('password-modal');
    const passwordForm = document.getElementById('password-form');
    const cancelPasswordBtn = document.getElementById('cancel-password-btn');
    const closePasswordModal = () => passwordModal.classList.add('hidden');
    cancelPasswordBtn.addEventListener('click', closePasswordModal);
    passwordForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(passwordForm);
        formData.append('action', 'adminChangePassword');
        try {
            const response = await fetch('/api/index.php', { method: 'POST', body: formData });
            const result = await response.json();
            if(result.success) {
                alert(result.message || 'Đổi mật khẩu thành công!');
                closePasswordModal();
            } else {
                alert('Lỗi: ' + result.message);
            }
        } catch (error) {
            alert('Lỗi kết nối khi đổi mật khẩu.');
        }
    });
    fetchUsers();
    }
    
    window.editUser = (id, name, email, role) => openUserModal('edit', { id, name, email, role });

    window.deleteUser = async (id) => {
        if (!confirm(`Bạn có chắc chắn muốn xóa thành viên ID: ${id}?`)) return;
        try {
            const formData = new FormData();
            formData.append('userId', id);
            const response = await fetch('/api/index.php?action=adminDeleteUser', { method: 'POST', body: formData });
            const result = await response.json();
            if (result.success) {
                alert('Xóa thành công!');
                fetchUsers();
            } else {
                alert('Lỗi: ' + (result.message || 'Không thể xóa.'));
            }
        } catch (error) {
            alert('Lỗi kết nối khi xóa.');
        }
    }
    
    
    // HÀM ĐỂ MỞ MODAL ĐỔI MẬT KHẨU
window.openPasswordModal = (id, email) => {
    const passwordModal = document.getElementById('password-modal');
    document.getElementById('password-form').reset();
    document.getElementById('password-user-id').value = id;
    document.getElementById('password-modal-user-email').textContent = email;
    passwordModal.classList.remove('hidden');
}


//================================================================
// VÙNG CÁC HÀM DÀNH RIÊNG CHO "QUẢN LÝ BÀI VIẾT"
//================================================================
function initializePostManagement() {
    const postsTbody = document.getElementById('posts-tbody');
    const formContainer = document.getElementById('post-form-container');
    const postForm = document.getElementById('post-form');
    const addPostBtn = document.getElementById('add-post-btn');
    const cancelPostBtn = document.getElementById('cancel-post-btn');
    const postTitleInput = document.getElementById('post-title');
    const postSlugInput = document.getElementById('post-name');

     const fetchPosts = async () => {
         // Khởi tạo TinyMCE cho textarea có id là 'post-content'
    tinymce.init({
        selector: 'textarea#post-content',
        plugins: 'lists link image media table code help wordcount',
        toolbar: 'undo redo | blocks | bold italic backcolor | \
                  alignleft aligncenter alignright alignjustify | \
                  bullist numlist outdent indent | removeformat | help',
        height: 400, // Chiều cao của trình soạn thảo
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
    });
    
            // Dùng lại API getPosts, trang đầu tiên
            const response = await fetch('/api/index.php?action=getPosts&page=1');
            const result = await response.json();
            postsTbody.innerHTML = '';
            if (result.success && result.posts) {
                result.posts.forEach(post => {
                    
                    // === BẮT ĐẦU PHẦN SỬA LỖI ===
                    let postDate = 'Chưa xác định'; // Giá trị mặc định
                    // Chỉ định dạng ngày tháng nếu post.post_date tồn tại và hợp lệ
                    if (post.post_date && post.post_date !== '0000-00-00 00:00:00') {
                        postDate = new Date(post.post_date).toLocaleDateString('vi-VN');
                    }
                    // === KẾT THÚC PHẦN SỬA LỖI ===

                    postsTbody.innerHTML += `
                        <tr>
                            <td class="p-3">${post.ID}</td>
                            <td class="p-3 font-medium">${post.post_title}</td>
                            <td class="p-3 text-sm text-gray-600">${postDate}</td> 
                            <td class="p-3 text-center space-x-3">
                                <button onclick="editPost(${post.ID})" class="text-blue-600">Sửa</button>
                                <button onclick="deletePost(${post.ID})" class="text-red-600">Xóa</button>
                            </td>
                        </tr>`;
                });
            }
        };

    const showForm = (mode = 'add', post = {}) => {
            document.getElementById('post-form-title').textContent = mode === 'add' ? 'Soạn bài viết mới' : 'Chỉnh sửa bài viết';
            
            // Dọn dẹp các trường input thủ công thay vì dùng form.reset()
            document.getElementById('post-id').value = '';
            document.getElementById('post-title').value = '';
            document.getElementById('post-name').value = '';
            document.getElementById('post-excerpt').value = '';
            document.getElementById('post-image-url').value = '';

            // Dùng API của TinyMCE để gán nội dung, đây là cách làm đúng
            if (mode === 'edit') {
                // Điền dữ liệu cho chế độ sửa
                document.getElementById('post-id').value = post.ID || '';
                document.getElementById('post-title').value = post.post_title;
                document.getElementById('post-name').value = post.post_name;
                document.getElementById('post-excerpt').value = post.post_excerpt;
                document.getElementById('post-image-url').value = post.post_image_url;
                tinymce.get('post-content').setContent(post.post_content || '');
            } else {
                // Xóa nội dung cho TinyMCE khi tạo bài mới
                tinymce.get('post-content').setContent('');
            }
            
            formContainer.classList.remove('hidden');
        };

    const hideForm = () => formContainer.classList.add('hidden');

    // Hàm tự động tạo slug từ tiêu đề
    const generateSlug = (str) => {
        str = str.replace(/^\s+|\s+$/g, ''); // trim
        str = str.toLowerCase();
        const from = "àáạảãâầấậẩẫăằắặẳẵèéẹẻẽêềếệểễìíịỉĩòóọỏõôồốộổỗơờớợởỡùúụủũưừứựửữỳýỵỷỹđ·/_,:;";
        const to   = "aaaaaaaaaaaaaaaaaeeeeeeeeeeeiiiiiooooooooooooooooouuuuuuuuuuuyyyyyd------";
        for (let i = 0, l = from.length; i < l; i++) {
            str = str.replace(new RegExp(from.charAt(i), 'g'), to.charAt(i));
        }
        str = str.replace(/[^a-z0-9 -]/g, '').replace(/\s+/g, '-').replace(/-+/g, '-');
        return str;
    };

    postTitleInput.addEventListener('keyup', () => {
        postSlugInput.value = generateSlug(postTitleInput.value);
    });

    addPostBtn.addEventListener('click', () => showForm('add'));
    cancelPostBtn.addEventListener('click', hideForm);

    postForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(postForm);
        const response = await fetch('/api/index.php?action=savePost', { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) {
            alert(result.message);
            hideForm();
            fetchPosts();
        } else {
            alert('Lỗi: ' + result.message);
        }
    });

    window.editPost = async (id) => {
        const response = await fetch(`/api/index.php?action=getPostDetails&id=${id}`);
        const result = await response.json();
        if(result.success) {
            showForm('edit', result.post);
        } else {
            alert('Lỗi: ' + result.message);
        }
    };

    window.deletePost = async (id) => {
        if (!confirm('Bạn có chắc chắn muốn xóa bài viết này không?')) return;
        const formData = new FormData();
        formData.append('id', id);
        const response = await fetch('/api/index.php?action=deletePost', { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) {
            alert(result.message);
            fetchPosts();
        } else {
            alert('Lỗi: ' + result.message);
        }
    };

    fetchPosts();
}


//================================================================
// VÙNG CÁC HÀM DÀNH RIÊNG CHO "DASHBOARD"
//================================================================
function initializeDashboard() {
    const statsTotalUsers = document.getElementById('stats-total-users');
    const statsTotalQuestions = document.getElementById('stats-total-questions');
    const statsTotalQuizzes = document.getElementById('stats-total-quizzes');
    const statsNewUsers = document.getElementById('stats-new-users');
    const chartCanvas = document.getElementById('usersChart');
    let usersChartInstance = null; // Để lưu lại biểu đồ cũ

    const fetchDashboardData = async () => {
        try {
            const response = await fetch('/api/index.php?action=getDashboardStats');
            const result = await response.json();

            if (result.success) {
                const data = result.data;
                statsTotalUsers.textContent = data.total_users;
                statsTotalQuestions.textContent = data.total_questions;
                statsTotalQuizzes.textContent = data.total_quizzes;
                statsNewUsers.textContent = data.new_users_last_7_days;

                // Chuẩn bị dữ liệu cho biểu đồ
                const labels = data.chart_data.map(item => new Date(item.registration_date).toLocaleDateString('vi-VN'));
                const values = data.chart_data.map(item => item.new_users);

                // Hủy biểu đồ cũ nếu tồn tại để vẽ lại
                if(usersChartInstance) {
                    usersChartInstance.destroy();
                }

                // Vẽ biểu đồ mới
                const ctx = chartCanvas.getContext('2d');
                usersChartInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Số người dùng mới',
                            data: values,
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true,
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1 // Chỉ hiển thị các số nguyên trên trục Y
                                }
                            }
                        }
                    }
                });

            } else {
                console.error("Lỗi tải dữ liệu dashboard:", result.message);
            }
        } catch (error) {
            console.error("Lỗi mạng khi tải dashboard:", error);
        }
    };

    fetchDashboardData();
}


//================================================================
// VÙNG CÁC HÀM DÀNH RIÊNG CHO "QUẢN LÝ MÔN HỌC"
//================================================================
function initializeSubjectManagement() {
    const subjectsTbody = document.getElementById('subjects-tbody');
    const subjectModal = document.getElementById('subject-modal');
    const subjectForm = document.getElementById('subject-form');

    const fetchSubjects = async () => {
        const response = await fetch('/api/index.php?action=getSubjectsList');
        const result = await response.json();
        subjectsTbody.innerHTML = '';
        if (result.success) {
            result.subjects.forEach(subject => {
                const row = `<tr>
                    <td class="p-3 border-b">${subject.id}</td>
                    <td class="p-3 border-b font-medium">${subject.name}</td>
                    <td class="p-3 border-b font-mono text-sm">${subject.slug}</td>
                    <td class="p-3 border-b text-center space-x-3">
                        <button onclick='openSubjectModal("edit", ${JSON.stringify(subject)})' class="text-blue-600">Sửa</button>
                        <button onclick="deleteSubject(${subject.id})" class="text-red-600">Xóa</button>
                    </td>
                </tr>`;
                subjectsTbody.insertAdjacentHTML('beforeend', row);
            });
        }
    };

    window.openSubjectModal = (mode = 'add', data = {}) => {
        subjectForm.reset();
        const title = document.getElementById('subject-modal-title');
        if (mode === 'edit') {
            title.textContent = 'Chỉnh sửa môn học';
            document.getElementById('subject-id').value = data.id;
            document.getElementById('subject-name').value = data.name;
            document.getElementById('subject-slug').value = data.slug;
            document.getElementById('subject-description').value = data.description;
            document.getElementById('subject-color').value = data.color;
        } else {
            title.textContent = 'Thêm môn học mới';
        }
        subjectModal.classList.remove('hidden');
    };

    window.closeSubjectModal = () => subjectModal.classList.add('hidden');

    subjectForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(subjectForm);
        const action = formData.get('id') ? 'updateSubject' : 'createSubject';

        const response = await fetch(`/api/index.php?action=${action}`, { method: 'POST', body: formData });
        const result = await response.json();
        if (result.success) {
            alert(result.message);
            closeSubjectModal();
            fetchSubjects();
        } else {
            alert('Lỗi: ' + result.message);
        }
    });

    window.deleteSubject = async (id) => {
        if (!confirm('Bạn có chắc không? Nếu có câu hỏi thuộc môn này, bạn sẽ không thể xóa.')) return;
        const formData = new FormData();
        formData.append('id', id);
        const response = await fetch('/api/index.php?action=deleteSubject', { method: 'POST', body: formData });
        const result = await response.json();
        if(result.success) {
            alert('Xóa thành công!');
            fetchSubjects();
        } else {
            alert('Lỗi: ' + result.message);
        }
    };

    fetchSubjects();
}


    //----------------------------------------------------------------
    // VÙNG GẮN SỰ KIỆN VÀ KHỞI CHẠY BAN ĐẦU
    //----------------------------------------------------------------

    // Gắn sự kiện click cho nút menu mobile và lớp phủ
    mobileMenuButton.addEventListener('click', toggleMobileMenu);
    mobileMenuOverlay.addEventListener('click', toggleMobileMenu);

    // Gắn sự kiện cho các nút tab trong sidebar
    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const page = button.getAttribute('data-page');
            if (page) {
                // Sử dụng hàm window.loadContent đã định nghĩa ở trên
                window.loadContent(page);
            }
        });
    });

    // Tải nội dung mặc định cho trang dashboard khi vào trang admin
    window.loadContent('dashboard');

});
        
    </script>
</body>
</html>