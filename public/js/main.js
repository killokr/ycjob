document.addEventListener('DOMContentLoaded', function() {
    // 自动消失的提示消息
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(() => {
                alert.remove();
            }, 500);
        }, 3000);
    });

    // 夜间模式切换事件监听（已通过head内联脚本初始化状态）
    const darkModeSwitch = document.getElementById('darkModeSwitch');
    const html = document.documentElement;

    // 同步开关状态（基于html标签上的class）
    if (darkModeSwitch) {
        if (html.classList.contains('dark')) {
            darkModeSwitch.checked = true;
        }

        darkModeSwitch.addEventListener('change', function() {
            if (this.checked) {
                html.classList.add('dark');
                localStorage.setItem('darkMode', 'enabled');
            } else {
                html.classList.remove('dark');
                localStorage.setItem('darkMode', 'disabled');
            }
        });
    }

    // 角色切换表单提交（异步提交不刷新页面）
    const roleSwitchForm = document.getElementById('roleSwitchForm');
    if (roleSwitchForm) {
        roleSwitchForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);

            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();
                if (result.success) {
                    // 关闭弹窗并刷新页面更新身份
                    const settingsModal = document.getElementById('settingsModal');
                    if (settingsModal) {
                        const modal = bootstrap.Modal.getInstance(settingsModal);
                        if (modal) {
                            modal.hide();
                        }
                    }
                    location.reload();
                } else {
                    alert(result.message || '切换失败');
                }
            } catch (error) {
                alert('网络错误，请稍后重试');
            }
        });
    }
});