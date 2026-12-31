function launchConfetti() {
    const canvas = document.createElement('canvas');
    canvas.style.position = 'fixed';
    canvas.style.inset = '0';
    canvas.style.width = '100vw';
    canvas.style.height = '100vh';
    canvas.style.pointerEvents = 'none';
    canvas.style.zIndex = '9999';
    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    if (!ctx) {
        canvas.remove();
        return;
    }

    const dpr = window.devicePixelRatio || 1;
    const width = window.innerWidth;
    const height = window.innerHeight;
    canvas.width = width * dpr;
    canvas.height = height * dpr;
    ctx.scale(dpr, dpr);

    const colors = ['#f9e29c', '#e6c15a', '#c82330', '#a81c26', '#ffffff', '#ffcf5c'];
    const particles = [];

    for (let i = 0; i < 130; i += 1) {
        const angle = (Math.random() * Math.PI * 2);
        const speed = 3 + Math.random() * 9;
        particles.push({
            x: width / 2 + (Math.random() - 0.5) * 160,
            y: height * 0.38 + (Math.random() - 0.5) * 80,
            vx: Math.cos(angle) * speed,
            vy: Math.sin(angle) * speed - 4.5,
            size: 5 + Math.random() * 6,
            color: colors[i % colors.length],
            rotation: Math.random() * 360,
            vr: (Math.random() - 0.5) * 12,
            alpha: 1,
        });
    }

    const startTime = performance.now();
    const duration = 2800;

    function tick(now) {
        const elapsed = now - startTime;
        ctx.clearRect(0, 0, width, height);

        let alive = false;
        for (const p of particles) {
            p.x += p.vx;
            p.y += p.vy;
            p.vy += 0.22;
            p.vx *= 0.99;
            p.rotation += p.vr;

            if (elapsed > duration * 0.6) {
                p.alpha = Math.max(0, 1 - (elapsed - duration * 0.6) / (duration * 0.4));
            }

            if (p.alpha > 0.01 && p.y < height + 40) {
                alive = true;
                ctx.save();
                ctx.globalAlpha = p.alpha;
                ctx.translate(p.x, p.y);
                ctx.rotate((p.rotation * Math.PI) / 180);
                ctx.fillStyle = p.color;
                ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size * 0.62);
                ctx.restore();
            }
        }

        if (alive && elapsed < duration) {
            requestAnimationFrame(tick);
        } else {
            canvas.remove();
        }
    }

    requestAnimationFrame(tick);
}

function initLuckyDraw() {
    const grid = document.getElementById('envelope-grid');
    if (!grid) {
        return;
    }

    const openUrl = grid.dataset.openUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const alreadyOpened = grid.dataset.alreadyOpened === '1';

    if (alreadyOpened) {
        return;
    }

    const modal = document.getElementById('reward-modal');
    const modalName = document.getElementById('modal-reward-name');
    const modalDesc = document.getElementById('modal-reward-desc');
    const modalCode = document.getElementById('modal-reward-code');
    const modalTime = document.getElementById('modal-reward-time');
    const errorBox = document.getElementById('draw-error-box');
    let isDrawing = false;

    const buttons = grid.querySelectorAll('[data-envelope-index]');

    buttons.forEach((btn) => {
        btn.addEventListener('click', async () => {
            if (isDrawing || btn.disabled) {
                return;
            }

            isDrawing = true;
            if (errorBox) {
                errorBox.classList.add('hidden');
                errorBox.textContent = '';
            }

            btn.classList.add('is-shaking');
            buttons.forEach((item) => {
                item.disabled = true;
                if (item !== btn) {
                    item.classList.add('is-locked');
                    item.classList.remove('is-interactive');
                }
            });

            const envelopeIndex = Number(btn.dataset.envelopeIndex);

            try {
                const [response] = await Promise.all([
                    fetch(openUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ envelope_index: envelopeIndex }),
                    }),
                    new Promise((resolve) => setTimeout(resolve, 680)),
                ]);

                const data = await response.json();

                if (!response.ok && response.status !== 409) {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                        return;
                    }
                    throw new Error(data.message || 'Có lỗi xảy ra khi mở lì xì. Vui lòng thử lại.');
                }

                btn.classList.remove('is-shaking', 'is-interactive');
                btn.classList.add('is-opened-winner');

                if (data.reward && modal) {
                    if (modalName) {
                        modalName.textContent = data.reward.name || 'Phần thưởng may mắn';
                    }
                    if (modalDesc) {
                        modalDesc.textContent = data.reward.description || 'Vui lòng xuất trình mã trúng thưởng tại quầy lễ tân META GYM để nhận quà.';
                    }
                    if (modalCode) {
                        modalCode.textContent = data.reward.claim_code || '';
                    }
                    if (modalTime) {
                        modalTime.textContent = data.reward.opened_at || '';
                    }

                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    launchConfetti();
                } else {
                    window.location.reload();
                }
            } catch (err) {
                isDrawing = false;
                btn.classList.remove('is-shaking');
                buttons.forEach((item) => {
                    item.disabled = false;
                    item.classList.remove('is-locked');
                    item.classList.add('is-interactive');
                });
                if (errorBox) {
                    errorBox.textContent = err.message || 'Không thể kết nối máy chủ.';
                    errorBox.classList.remove('hidden');
                }
            }
        });
    });

    const closeBtns = document.querySelectorAll('[data-close-reward-modal]');
    closeBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            window.location.reload();
        });
    });
}

function initCopyButtons() {
    document.querySelectorAll('[data-copy-target]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const targetId = btn.dataset.copyTarget;
            const targetEl = document.getElementById(targetId);
            if (!targetEl) {
                return;
            }
            const text = targetEl.textContent.trim();
            if (!text) {
                return;
            }
            try {
                await navigator.clipboard.writeText(text);
                const original = btn.textContent;
                btn.textContent = 'Đã sao chép!';
                setTimeout(() => {
                    btn.textContent = original;
                }, 1800);
            } catch {
                // Ignore clipboard errors in restricted contexts
            }
        });
    });
}

function initPhoneInputs() {
    document.querySelectorAll('[data-vn-phone]').forEach((input) => {
        input.addEventListener('input', () => {
            const cleaned = input.value.replace(/\D/g, '').slice(0, 10);
            if (input.value !== cleaned) {
                input.value = cleaned;
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initLuckyDraw();
    initCopyButtons();
    initPhoneInputs();
});
