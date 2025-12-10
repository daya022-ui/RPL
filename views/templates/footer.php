<?php  
/**  
 * SkillSync - Footer Template  
 * Template footer untuk semua halaman  
 */  
?>  

    </div>  
    <!-- End Main Content Wrapper -->  

    <!-- Footer -->  
    <footer class="mt-auto" style="background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); border-top: 1px solid rgba(14, 165, 233, 0.1); padding: 40px 20px; margin-top: 60px;">  
        <div class="container-fluid">  
            <div class="row g-4">  
                <!-- Company Info -->  
                <div class="col-md-4 col-lg-3">  
                    <div class="d-flex align-items-center gap-2 mb-3">  
                        <div style="width: 35px; height: 35px; background: linear-gradient(135deg, #0ea5e9 0%, #1e40af 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 18px; font-weight: 700;">  
                            S  
                        </div>  
                        <span style="background: linear-gradient(135deg, #0ea5e9, #1e40af); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 700; font-size: 18px;">  
                            SkillSync  
                        </span>  
                    </div>  
                    <p class="text-muted small mb-3" style="line-height: 1.6;">  
                        Platform terintegrasi untuk manajemen skill, proyek, dan pengembangan karir tim Anda.  
                    </p>  
                    <div class="d-flex gap-2">  
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">  
                            <i class="fab fa-facebook-f"></i>  
                        </a>  
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">  
                            <i class="fab fa-twitter"></i>  
                        </a>  
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">  
                            <i class="fab fa-linkedin-in"></i>  
                        </a>  
                        <a href="#" class="btn btn-sm btn-outline-light rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">  
                            <i class="fab fa-instagram"></i>  
                        </a>  
                    </div>  
                </div>  

                <!-- Quick Links -->  
                <div class="col-md-4 col-lg-2">  
                    <h6 class="text-uppercase mb-3" style="font-size: 12px; letter-spacing: 1px; font-weight: 700; color: #0ea5e9;">Quick Links</h6>  
                    <ul class="list-unstyled">  
                        <li class="mb-2"><a href="/dashboard" class="text-muted text-decoration-none small" style="transition: 0.3s;">Dashboard</a></li>  
                        <li class="mb-2"><a href="/projects" class="text-muted text-decoration-none small" style="transition: 0.3s;">Projects</a></li>  
                        <li class="mb-2"><a href="/tasks" class="text-muted text-decoration-none small" style="transition: 0.3s;">Tasks</a></li>  
                        <li class="mb-2"><a href="/team" class="text-muted text-decoration-none small" style="transition: 0.3s;">Team</a></li>  
                    </ul>  
                </div>  

                <!-- Help & Support -->  
                <div class="col-md-4 col-lg-2">  
                    <h6 class="text-uppercase mb-3" style="font-size: 12px; letter-spacing: 1px; font-weight: 700; color: #0ea5e9;">Support</h6>  
                    <ul class="list-unstyled">  
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none small" style="transition: 0.3s;">Documentation</a></li>  
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none small" style="transition: 0.3s;">Help Center</a></li>  
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none small" style="transition: 0.3s;">Contact Us</a></li>  
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none small" style="transition: 0.3s;">Status</a></li>  
                    </ul>  
                </div>  

                <!-- Legal -->  
                <div class="col-md-4 col-lg-2">  
                    <h6 class="text-uppercase mb-3" style="font-size: 12px; letter-spacing: 1px; font-weight: 700; color: #0ea5e9;">Legal</h6>  
                    <ul class="list-unstyled">  
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none small" style="transition: 0.3s;">Privacy Policy</a></li>  
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none small" style="transition: 0.3s;">Terms of Service</a></li>  
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none small" style="transition: 0.3s;">Security</a></li>  
                        <li class="mb-2"><a href="#" class="text-muted text-decoration-none small" style="transition: 0.3s;">Compliance</a></li>  
                    </ul>  
                </div>  

                <!-- Newsletter -->  
                <div class="col-md-12 col-lg-3">  
                    <h6 class="text-uppercase mb-3" style="font-size: 12px; letter-spacing: 1px; font-weight: 700; color: #0ea5e9;">Newsletter</h6>  
                    <p class="text-muted small mb-3">Subscribe untuk update terbaru dan tips pengembangan skill.</p>  
                    <form class="d-flex gap-2" onsubmit="return subscribeNewsletter();">  
                        <input type="email" class="form-control form-control-sm bg-transparent border-light text-light" placeholder="Email Anda" required>  
                        <button type="submit" class="btn btn-sm btn-info">  
                            <i class="fas fa-paper-plane"></i>  
                        </button>  
                    </form>  
                </div>  
            </div>  

            <!-- Divider -->  
            <hr style="border-color: rgba(14, 165, 233, 0.1); margin: 30px 0;">  

            <!-- Bottom Footer -->  
            <div class="row">  
                <div class="col-md-6 text-center text-md-start">  
                                        <p class="text-muted small mb-0">
                        &copy; 2024 SkillSync. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="text-muted small mb-0">
                        Made with <i class="fas fa-heart text-danger"></i> by <a href="#" class="text-info text-decoration-none">SkillSync Team</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button id="backToTopBtn" class="btn btn-info rounded-circle" style="position: fixed; bottom: 30px; right: 30px; width: 45px; height: 45px; display: none; align-items: center; justify-content: center; z-index: 999; box-shadow: 0 5px 15px rgba(14, 165, 233, 0.3); transition: all 0.3s ease;" onclick="backToTop()">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- AOS Animation JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    <!-- Toastr Notifications -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- Socket.io for Real-time -->
    <script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>

    <!-- Custom JS -->
    <script src="/assets/js/main.js"></script>
    <script src="/assets/js/animations.js"></script>
    <script src="/assets/js/api.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });

        // Back to Top Button
        window.addEventListener('scroll', () => {
            const btn = document.getElementById('backToTopBtn');
            if (window.pageYOffset > 300) {
                btn.style.display = 'flex';
            } else {
                btn.style.display = 'none';
            }
        });

        function backToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Notification Setup
        document.getElementById('notificationBell').addEventListener('click', (e) => {
            e.preventDefault();
            new bootstrap.Modal(document.getElementById('notificationModal')).show();
            loadNotifications();
        });

        // Load User Info
        async function loadUserInfo() {
            try {
                const response = await fetch('/api/auth/me', {
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('token')}`
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    if (data.success) {
                        const user = data.data;
                        document.getElementById('userName').textContent = user.first_name + ' ' + user.last_name;
                        document.getElementById('userAvatar').src = user.avatar || '/assets/images/default-avatar.png';
                        
                        // Show admin section if admin
                        if (['ADMIN', 'HR'].includes(user.role)) {
                            document.getElementById('adminSection').style.display = 'block';
                        }
                    }
                }
            } catch (error) {
                console.error('Error loading user info:', error);
            }
        }

        // Load Notifications
        async function loadNotifications() {
            try {
                const response = await fetch('/api/notifications?limit=10', {
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('token')}`
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    if (data.success) {
                        const notificationList = document.getElementById('notificationList');
                        const notifications = data.data.notifications;
                        
                        if (notifications.length === 0) {
                            notificationList.innerHTML = `
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-inbox fa-2x mb-2 opacity-50"></i>
                                    <p>No notifications</p>
                                </div>
                            `;
                        } else {
                            notificationList.innerHTML = notifications.map(notif => `
                                <div class="notification-item p-3 mb-2 rounded" style="background: rgba(14, 165, 233, 0.1); border-left: 3px solid ${notif.read ? 'transparent' : '#0ea5e9'}; cursor: pointer;" onclick="markNotificationAsRead(${notif.id})">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <h6 class="mb-0" style="font-size: 14px;">${notif.title}</h6>
                                        <small class="text-muted">${new Date(notif.created_at).toLocaleDateString()}</small>
                                    </div>
                                    <p class="mb-0 small text-muted">${notif.message}</p>
                                </div>
                            `).join('');
                            
                            const unreadCount = notifications.filter(n => !n.read).length;
                            const badge = document.getElementById('notificationBadge');
                            if (unreadCount > 0) {
                                badge.textContent = unreadCount;
                                badge.style.display = 'inline-block';
                            } else {
                                badge.style.display = 'none';
                            }
                        }
                    }
                }
            } catch (error) {
                console.error('Error loading notifications:', error);
            }
        }

        // Mark Notification as Read
        async function markNotificationAsRead(notificationId) {
            try {
                const response = await fetch(`/api/notifications/${notificationId}/read`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('token')}`
                    }
                });
                
                if (response.ok) {
                    loadNotifications();
                }
            } catch (error) {
                console.error('Error marking notification as read:', error);
            }
        }

        // Mark All Notifications as Read
        async function markAllNotificationsAsRead() {
            try {
                const response = await fetch('/api/notifications/read-all', {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('token')}`
                    }
                });
                
                if (response.ok) {
                    loadNotifications();
                    showToast('All notifications marked as read', 'success');
                }
            } catch (error) {
                console.error('Error marking all notifications as read:', error);
            }
        }

        // Logout Function
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                localStorage.removeItem('token');
                window.location.href = '/login';
            }
        }

        // Show Toast Notification
        function showToast(message, type = 'info', duration = 3000) {
            toastr.options = {
                "closeButton": true,
                "debug": false,
                "newestOnTop": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": duration,
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };

            const typeMap = {
                'info': 'info',
                'success': 'success',
                'warning': 'warning',
                'error': 'error'
            };

            toastr[typeMap[type]](message);
        }

        // Subscribe Newsletter
        function subscribeNewsletter() {
            const email = event.target.querySelector('input[type="email"]').value;
            
            fetch('/api/newsletter/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ email })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Successfully subscribed!', 'success');
                    event.target.reset();
                } else {
                    showToast(data.message || 'Subscription failed', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Subscription failed', 'error');
            });

            return false;
        }

        // Toggle Sidebar (Mobile)
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const wrapper = document.querySelector('.main-wrapper');
            
            sidebar.style.left = sidebar.style.left === '0px' ? '-250px' : '0px';
            wrapper.style.marginLeft = wrapper.style.marginLeft === '0px' ? '250px' : '0px';
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            loadUserInfo();
            loadNotifications();
            
            // Refresh notifications every 30 seconds
            setInterval(loadNotifications, 30000);
        });

        // Sidebar Link Highlighting
        document.querySelectorAll('.sidebar-link').forEach(link => {
            if (link.href === window.location.href) {
                link.classList.add('active');
                link.style.color = '#0ea5e9';
                link.style.background = 'rgba(14, 165, 233, 0.1)';
                link.style.borderLeftColor = '#0ea5e9';
            }
        });

        // Add hover effect to sidebar links
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('mouseenter', function() {
                if (!this.classList.contains('active')) {
                    this.style.background = 'rgba(14, 165, 233, 0.05)';
                    this.style.color = '#cbd5e1';
                }
            });
            
            link.addEventListener('mouseleave', function() {
                if (!this.classList.contains('active')) {
                    this.style.background = 'transparent';
                    this.style.color = '#cbd5e1';
                }
            });
        });
    </script>
</body>
</html>