const POINT_COUNT_DESKTOP = 140;
const POINT_COUNT_MOBILE = 90;

export function initHeroCanvas({ reducedMotion, reduceMotionQuery } = {}) {
    const canvas = document.getElementById('hero-canvas');
    const hero = canvas ? canvas.closest('.hero') : null;
    if (!canvas || !hero) {
        return null;
    }

    const state = {
        ctx: null,
        raf: null,
        points: [],
        pointer: { x: 0, y: 0, targetX: 0, targetY: 0 },
        timeStart: performance.now(),
        paused: false,
        dpr: Math.min(window.devicePixelRatio || 1, 2),
    };

    const applyReducedMotion = (matches) => {
        if (matches) {
            teardown();
            canvas.dataset.state = 'disabled';
            hero.dataset.fallback = 'true';
        } else {
            hero.dataset.fallback = 'false';
            canvas.removeAttribute('data-state');
            setup();
        }
    };

    const createPoints = (count) => {
        const items = [];
        for (let i = 0; i < count; i += 1) {
            const phi = Math.random() * Math.PI * 2;
            const costheta = Math.random() * 2 - 1;
            const u = Math.random();
            const theta = Math.acos(costheta);
            const r = Math.cbrt(u);
            const base = {
                x: r * Math.sin(theta) * Math.cos(phi),
                y: r * Math.sin(theta) * Math.sin(phi),
                z: r * Math.cos(theta),
            };
            items.push({
                base,
                radius: 0.6 + Math.random() * 0.9,
                hue: 220 + Math.random() * 80,
                speed: 0.6 + Math.random() * 0.8,
            });
        }
        return items;
    };

    const resize = () => {
        const { clientWidth, clientHeight } = canvas;
        const dpr = state.dpr;
        canvas.width = clientWidth * dpr;
        canvas.height = clientHeight * dpr;
        if (state.ctx) {
            state.ctx.setTransform(1, 0, 0, 1, 0, 0);
            state.ctx.scale(dpr, dpr);
        }
    };

    const rotatePoint = (point, time, pointerX, pointerY) => {
        const wave = Math.sin(time * 0.6 + point.x * 6) * 0.04;
        const rotY = pointerX * 0.45 + time * 0.08;
        const rotX = pointerY * 0.45 + time * 0.1;
        const cosY = Math.cos(rotY);
        const sinY = Math.sin(rotY);
        const cosX = Math.cos(rotX);
        const sinX = Math.sin(rotX);

        const xz = point.x * cosY - point.z * sinY;
        const zz = point.x * sinY + point.z * cosY;

        const yz = point.y * cosX - zz * sinX;
        const zy = point.y * sinX + zz * cosX;

        return {
            x: xz * 1.45,
            y: (yz + wave) * 1.35,
            z: zy,
        };
    };

    const draw = () => {
        if (!state.ctx) return;
        const ctx = state.ctx;
        const width = canvas.clientWidth;
        const height = canvas.clientHeight;
        ctx.clearRect(0, 0, width, height);

        state.pointer.x += (state.pointer.targetX - state.pointer.x) * 0.05;
        state.pointer.y += (state.pointer.targetY - state.pointer.y) * 0.05;

        const time = (performance.now() - state.timeStart) / 1000;
        const depth = 3.2;
        const focus = Math.min(width, height) * 0.42;

        const projected = [];
        for (const point of state.points) {
            const rotated = rotatePoint(point.base, time * point.speed, state.pointer.x, state.pointer.y);
            const perspective = focus / (depth - rotated.z);
            const x = width / 2 + rotated.x * perspective;
            const y = height / 2 + rotated.y * perspective;
            const radius = Math.max(0.9, point.radius * (perspective / 140));
            const alpha = Math.min(0.85, 0.25 + (perspective / 320));
            projected.push({ x, y, radius, alpha, hue: point.hue });
        }

        projected.sort((a, b) => a.alpha - b.alpha);

        ctx.lineWidth = 0.6;
        for (let i = 0; i < projected.length; i += 1) {
            const current = projected[i];
            for (let j = i + 1; j < projected.length && j < i + 6; j += 1) {
                const target = projected[j];
                const dx = current.x - target.x;
                const dy = current.y - target.y;
                const distSq = dx * dx + dy * dy;
                if (distSq < 22_000) {
                    const opacity = 0.12 - distSq / 200_000;
                    if (opacity > 0) {
                        ctx.strokeStyle = `rgba(146, 132, 255, ${opacity})`;
                        ctx.beginPath();
                        ctx.moveTo(current.x, current.y);
                        ctx.lineTo(target.x, target.y);
                        ctx.stroke();
                    }
                }
            }
        }

        for (const point of projected) {
            ctx.beginPath();
            ctx.fillStyle = `hsla(${point.hue}, 82%, 72%, ${point.alpha})`;
            ctx.arc(point.x, point.y, point.radius, 0, Math.PI * 2);
            ctx.fill();
        }

        state.raf = requestAnimationFrame(draw);
    };

    const setup = () => {
        if (state.ctx) {
            cancelAnimationFrame(state.raf);
        }
        const ctx = canvas.getContext('2d');
        if (!ctx) {
            teardown();
            return;
        }
        state.ctx = ctx;
        state.points = createPoints(window.innerWidth < 720 ? POINT_COUNT_MOBILE : POINT_COUNT_DESKTOP);
        state.timeStart = performance.now();
        resize();
        if (!state.boundResize) {
            state.boundResize = resize;
            window.addEventListener('resize', resize);
        }
        if (!state.boundPointer) {
            state.boundPointer = (event) => {
                const rect = canvas.getBoundingClientRect();
                const x = (event.clientX - rect.left) / rect.width;
                const y = (event.clientY - rect.top) / rect.height;
                state.pointer.targetX = (x - 0.5) * 2;
                state.pointer.targetY = (y - 0.5) * 2;
            };
            window.addEventListener('pointermove', state.boundPointer);
        }
        if (!state.boundVisibility) {
            state.boundVisibility = () => {
                state.paused = document.visibilityState !== 'visible';
                if (state.paused) {
                    cancelAnimationFrame(state.raf);
                } else {
                    state.timeStart = performance.now();
                    draw();
                }
            };
            document.addEventListener('visibilitychange', state.boundVisibility);
        }
        hero.dataset.fallback = 'false';
        draw();
    };

    const teardown = () => {
        if (state.boundResize) {
            window.removeEventListener('resize', state.boundResize);
            state.boundResize = null;
        }
        if (state.boundPointer) {
            window.removeEventListener('pointermove', state.boundPointer);
            state.boundPointer = null;
        }
        if (state.boundVisibility) {
            document.removeEventListener('visibilitychange', state.boundVisibility);
            state.boundVisibility = null;
        }
        if (state.raf) {
            cancelAnimationFrame(state.raf);
        }
        if (state.ctx) {
            state.ctx.clearRect(0, 0, canvas.clientWidth, canvas.clientHeight);
        }
        state.ctx = null;
        canvas.dataset.state = 'disabled';
        if (hero) {
            hero.dataset.fallback = 'true';
        }
    };

    const handleLeave = () => {
        state.pointer.targetX = 0;
        state.pointer.targetY = 0;
    };

    canvas.addEventListener('pointerleave', handleLeave);

    applyReducedMotion(Boolean(reducedMotion));

    const handleMotionChange = (event) => {
        state.pointer.targetX = 0;
        state.pointer.targetY = 0;
        applyReducedMotion(event.matches);
    };

    if (reduceMotionQuery && typeof reduceMotionQuery.addEventListener === 'function') {
        reduceMotionQuery.addEventListener('change', handleMotionChange);
    }

    return {
        destroy() {
            canvas.removeEventListener('pointerleave', handleLeave);
            if (reduceMotionQuery && typeof reduceMotionQuery.removeEventListener === 'function') {
                reduceMotionQuery.removeEventListener('change', handleMotionChange);
            }
            teardown();
        },
    };
}
