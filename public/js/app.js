document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const sidebarOverlay = document.querySelector('[data-shell-overlay]');
    const sidebarToggles = document.querySelectorAll('[data-sidebar-toggle]');
    const mobileTopbar = document.querySelector('.mobile-topbar');
    const mobileNav = document.querySelector('[data-mobile-nav]');

    const closeSidebar = function () {
        body.classList.remove('sidebar-open');

        sidebarToggles.forEach(function (toggle) {
            toggle.setAttribute('aria-expanded', 'false');
        });
    };

    sidebarToggles.forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            const isOpen = body.classList.toggle('sidebar-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });
    });

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

    if (mobileTopbar || mobileNav) {
        let lastScroll = 0;
        const threshold = 72;

        window.addEventListener('scroll', function () {
            const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
            const shouldHide = currentScroll > lastScroll && currentScroll > threshold && !body.classList.contains('sidebar-open');

            if (mobileTopbar) {
                mobileTopbar.classList.toggle('is-hidden', shouldHide);
            }

            if (mobileNav) {
                mobileNav.classList.toggle('is-hidden', shouldHide);
            }

            lastScroll = Math.max(currentScroll, 0);
        }, { passive: true });
    }
});

window.toggleLike = function (photoId) {
    const card = document.getElementById('photo-' + photoId);
    if (!card) return;

    const btn = card.querySelector('.like-btn');
    const icon = btn.querySelector('svg');
    const countEl = document.getElementById('likes-count-' + photoId);

    fetch('/foto/' + photoId + '/like', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'liked') {
            btn.classList.add('is-active');
            icon.setAttribute('fill', 'currentColor');
            icon.classList.add('icon-filled');
        } else {
            btn.classList.remove('is-active');
            icon.setAttribute('fill', 'none');
            icon.classList.remove('icon-filled');
        }
        
        if (countEl && data.likes_count !== undefined) {
            countEl.textContent = data.likes_count + ' suka';
        }
    })
    .catch(error => console.error('Error toggling like:', error));
};

window.toggleSave = function (photoId) {
    const card = document.getElementById('photo-' + photoId);
    if (!card) return;

    const btn = card.querySelector('.save-btn');
    const icon = btn.querySelector('svg');

    fetch('/foto/' + photoId + '/simpan', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'saved') {
            btn.classList.add('is-active');
            icon.setAttribute('fill', 'currentColor');
            icon.classList.add('icon-filled');
        } else {
            btn.classList.remove('is-active');
            icon.setAttribute('fill', 'none');
            icon.classList.remove('icon-filled');
        }
    })
    .catch(error => console.error('Error toggling save:', error));
};

let currentActivePhotoId = null;

window.openCommentModal = function (photoId) {
    currentActivePhotoId = photoId;
    
    const modal = document.getElementById('ig-comment-modal');
    const listContainer = document.getElementById('ig-modal-comments-list');
    const input = document.getElementById('ig-modal-comment-input');
    const photoEl = document.getElementById('ig-modal-photo');
    
    // Header elements
    const avatarHeader = document.getElementById('ig-modal-avatar-header');
    const usernameHeader = document.getElementById('ig-modal-username-header');
    const titleHeader = document.getElementById('ig-modal-title-header');
    
    // Pinned Caption elements
    const avatarCaption = document.getElementById('ig-modal-avatar-caption');
    const usernameCaption = document.getElementById('ig-modal-username-caption');
    const descCaption = document.getElementById('ig-modal-desc-caption');
    const timeCaption = document.getElementById('ig-modal-time-caption');
    
    // Likes and timestamps
    const likesCountEl = document.getElementById('ig-modal-likes-count');
    const timeUnderEl = document.getElementById('ig-modal-time-under');
    const likeBtn = document.getElementById('ig-modal-like-btn');
    
    if (modal) {
        modal.classList.add('is-visible');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden'; // Prevent background page scroll
    }
    
    if (listContainer) {
        listContainer.innerHTML = `
            <div class="ig-modal-loading">
                <div class="ig-spinner"></div>
            </div>
        `;
    }
    
    if (photoEl) {
        photoEl.src = '';
        photoEl.style.opacity = '0';
    }
    
    if (input) {
        input.value = '';
        input.focus();
    }
    window.checkModalInput();
    
    // Fetch comments & photo metadata via AJAX
    fetch(`/foto/${photoId}/komentar`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(payload => {
        // 1. Populate Photo Panel
        if (photoEl) {
            photoEl.src = payload.photo_url;
            photoEl.style.transition = 'opacity 0.35s ease';
            photoEl.style.opacity = '1';
        }
        
        // 2. Populate Header
        if (avatarHeader) avatarHeader.textContent = payload.owner_initial;
        if (usernameHeader) usernameHeader.textContent = payload.owner_username;
        if (titleHeader) titleHeader.textContent = payload.photo_title;
        
        // 3. Populate Pinned Caption Row
        if (avatarCaption) avatarCaption.textContent = payload.owner_initial;
        if (usernameCaption) usernameCaption.textContent = payload.owner_username;
        if (descCaption) {
            descCaption.textContent = payload.photo_desc 
                ? `${payload.photo_title} - ${payload.photo_desc}` 
                : payload.photo_title;
        }
        if (timeCaption) timeCaption.textContent = payload.photo_time;
        
        // 4. Populate Likes Count & Like Button Status
        if (likesCountEl) likesCountEl.textContent = `${payload.likes_count} suka`;
        if (timeUnderEl) timeUnderEl.textContent = payload.photo_time;
        
        if (likeBtn) {
            const heartSvg = likeBtn.querySelector('svg');
            if (payload.is_liked) {
                likeBtn.classList.add('is-active');
                heartSvg.setAttribute('fill', 'currentColor');
                heartSvg.classList.add('icon-filled');
            } else {
                likeBtn.classList.remove('is-active');
                heartSvg.setAttribute('fill', 'none');
                heartSvg.classList.remove('icon-filled');
            }
        }
        
        // 5. Populate Comments List
        if (!listContainer) return;
        listContainer.innerHTML = '';
        
        if (payload.comments.length === 0) {
            listContainer.innerHTML = `
                <div class="ig-modal-empty">
                    <p class="ig-empty-title">Belum ada komentar</p>
                    <p class="ig-empty-subtitle">Mulai percakapan dengan menambahkan komentar pertama.</p>
                </div>
            `;
        } else {
            payload.comments.forEach(comment => {
                const row = document.createElement('div');
                row.className = 'ig-modal-comment-row';
                row.innerHTML = `
                    <span class="ig-user-avatar">${comment.initial}</span>
                    <div class="ig-comment-content">
                        <div class="ig-comment-bubble">
                            <strong class="ig-comment-username">${comment.username}</strong>
                            <span class="ig-comment-text">${comment.content}</span>
                        </div>
                        <span class="ig-comment-time">${comment.created_at}</span>
                    </div>
                `;
                listContainer.appendChild(row);
            });
            // Smoothly scroll to bottom
            listContainer.scrollTop = listContainer.scrollHeight;
        }
    })
    .catch(err => {
        console.error('Error loading comments:', err);
        if (listContainer) {
            listContainer.innerHTML = `
                <div class="ig-modal-error">Gagal memuat detail komentar. Silakan coba lagi.</div>
            `;
        }
    });
};

window.closeCommentModal = function () {
    const modal = document.getElementById('ig-comment-modal');
    if (modal) {
        modal.classList.remove('is-visible');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = ''; // Restore background scroll
    }
    currentActivePhotoId = null;
};

window.addModalEmoji = function (emoji) {
    const input = document.getElementById('ig-modal-comment-input');
    if (input) {
        input.value += emoji;
        input.focus();
        window.checkModalInput();
    }
};

window.checkModalInput = function () {
    const input = document.getElementById('ig-modal-comment-input');
    const btn = document.getElementById('ig-modal-comment-submit');
    if (input && btn) {
        if (input.value.trim().length > 0) {
            btn.classList.add('is-active');
        } else {
            btn.classList.remove('is-active');
        }
    }
};

window.toggleModalLike = function () {
    if (!currentActivePhotoId) return;
    
    fetch(`/foto/${currentActivePhotoId}/like`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        // 1. Update Modal heart button & count
        const heartBtn = document.getElementById('ig-modal-like-btn');
        const heartSvg = heartBtn.querySelector('svg');
        const likesText = document.getElementById('ig-modal-likes-count');
        
        if (data.status === 'liked') {
            heartBtn.classList.add('is-active');
            heartSvg.setAttribute('fill', 'currentColor');
            heartSvg.classList.add('icon-filled');
        } else {
            heartBtn.classList.remove('is-active');
            heartSvg.setAttribute('fill', 'none');
            heartSvg.classList.remove('icon-filled');
        }
        
        if (likesText) {
            likesText.textContent = `${data.likes_count} suka`;
        }
        
        // 2. Synchronize back to home feed photo-card background like button & count
        const feedLikeBtn = document.querySelector(`.like-btn[onclick*="toggleLike(${currentActivePhotoId})"]`);
        if (feedLikeBtn) {
            const feedHeartSvg = feedLikeBtn.querySelector('svg');
            if (data.status === 'liked') {
                feedLikeBtn.classList.add('is-active');
                feedHeartSvg.setAttribute('fill', 'currentColor');
                feedHeartSvg.classList.add('icon-filled');
            } else {
                feedLikeBtn.classList.remove('is-active');
                feedHeartSvg.setAttribute('fill', 'none');
                feedHeartSvg.classList.remove('icon-filled');
            }
        }
        
        const feedLikesCount = document.getElementById(`likes-count-${currentActivePhotoId}`);
        if (feedLikesCount) {
            feedLikesCount.textContent = `${data.likes_count} suka`;
        }
    })
    .catch(console.error);
};

window.submitModalComment = function (event) {
    event.preventDefault();
    if (!currentActivePhotoId) return;
    
    const input = document.getElementById('ig-modal-comment-input');
    const btn = document.getElementById('ig-modal-comment-submit');
    const content = input.value.trim();
    
    if (!content) return;
    
    btn.disabled = true;
    
    fetch(`/foto/${currentActivePhotoId}/komentar`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            isi_komentar: content
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            input.value = '';
            window.checkModalInput();
            
            // Append dynamically to modal comments list
            const listContainer = document.getElementById('ig-modal-comments-list');
            if (listContainer) {
                const empty = listContainer.querySelector('.ig-modal-empty');
                if (empty) empty.remove();
                
                const row = document.createElement('div');
                row.className = 'ig-modal-comment-row animate-pop-in';
                row.innerHTML = `
                    <span class="ig-user-avatar">${data.comment.initial}</span>
                    <div class="ig-comment-content">
                        <div class="ig-comment-bubble">
                            <strong class="ig-comment-username">${data.comment.username}</strong>
                            <span class="ig-comment-text">${data.comment.content}</span>
                        </div>
                        <span class="ig-comment-time">${data.comment.created_at}</span>
                    </div>
                `;
                listContainer.appendChild(row);
                
                // Animate scroll to bottom
                listContainer.scrollTo({
                    top: listContainer.scrollHeight,
                    behavior: 'smooth'
                });
            }
            
            // Synchronize back to feed card background comments list
            const feedList = document.getElementById('comments-list-' + currentActivePhotoId);
            if (feedList) {
                const newComment = document.createElement('div');
                newComment.className = 'ig-comment-item';
                newComment.innerHTML = `
                    <span class="ig-comment-username">${data.comment.username}</span>
                    <span class="ig-comment-text">${data.comment.content}</span>
                `;
                feedList.appendChild(newComment);
            }
            
            // Synchronously update comments counter/view-all link on the card
            const card = document.getElementById('comments-list-' + currentActivePhotoId)?.closest('.ig-comment-section');
            if (card) {
                const viewAllSpan = card.querySelector('.ig-view-all-link');
                if (viewAllSpan) {
                    const text = viewAllSpan.textContent;
                    const matches = text.match(/\d+/);
                    if (matches) {
                        const count = parseInt(matches[0]) + 1;
                        viewAllSpan.textContent = `Lihat semua ${count} komentar`;
                    }
                } else {
                    const commentItems = card.querySelectorAll('.ig-comment-item');
                    if (commentItems.length > 3) {
                        const viewAllDiv = document.createElement('div');
                        viewAllDiv.innerHTML = `
                            <span class="ig-view-all-link view-all-comments" onclick="openCommentModal(${currentActivePhotoId})">
                                Lihat semua ${commentItems.length} komentar
                            </span>
                        `;
                        const commentsList = card.querySelector('.ig-comments-list');
                        card.insertBefore(viewAllDiv, commentsList);
                    }
                }
            }
        }
    })
    .catch(err => console.error('Error posting comment:', err))
    .finally(() => {
        btn.disabled = false;
    });
};

// Handle AJAX Comment Submission for Show Detail View (Fallback/Safety)
document.addEventListener('submit', function (event) {
    if (event.target.classList.contains('ajax-comment-form')) {
        event.preventDefault();
        
        const form = event.target;
        const photoId = form.dataset.photoId;
        const isDetail = form.dataset.detail === 'true';
        const input = form.querySelector('input[name="isi_komentar"]');
        const submitBtn = form.querySelector('button[type="submit"]');
        const content = input.value.trim();
        
        if (!content) return;
        if (submitBtn) submitBtn.disabled = true;
        
        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                isi_komentar: content
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                input.value = '';
                
                if (isDetail) {
                    const scrollArea = document.getElementById('comments-scroll-area-' + photoId);
                    if (scrollArea) {
                        const emptyState = scrollArea.querySelector('.comments-empty');
                        if (emptyState) emptyState.remove();
                        
                        const newComment = document.createElement('div');
                        newComment.className = 'comment-row';
                        newComment.style.animation = 'fadeIn 0.4s ease forwards';
                        newComment.innerHTML = `
                            <span class="comment-avatar">${data.comment.initial}</span>
                            <div class="comment-content">
                                <strong>${data.comment.username}</strong>
                                <p>${data.comment.content}</p>
                            </div>
                        `;
                        scrollArea.appendChild(newComment);
                        scrollArea.scrollTop = scrollArea.scrollHeight;
                    }
                }
            }
        })
        .catch(error => console.error('Error submitting comment:', error))
        .finally(() => {
            if (submitBtn) submitBtn.disabled = false;
        });
    }
});

// Helper animation style
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
`;
document.head.appendChild(style);

window.sharePhoto = function (url) {
    if (navigator.share) {
        navigator.share({
            title: 'Galeri Foto',
            url: url
        }).catch(console.error);
    } else {
        navigator.clipboard.writeText(url).then(() => {
            alert('Tautan disalin ke clipboard!');
        }).catch(console.error);
    }
};
