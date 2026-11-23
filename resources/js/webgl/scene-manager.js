const sceneModules = {
    1: () => import('./scenes/harmonic-currents'),
    2: () => import('./scenes/instrument-sculpture'),
    3: () => import('./scenes/stage-atmosphere'),
};

const labColors = {
    tbl: '#ededed',
    tsl: '#b58b52',
    tvl: '#a985d6',
    tel: '#d8d8d3',
};

class SceneManager {
    constructor(canvas) {
        this.canvas = canvas;
        this.instance = null;
        this.visible = false;
        this.raf = 0;
        this.lastTime = 0;
        this.pointer = { x: 0, y: 0 };
        this.onPointerMove = (event) => {
            this.pointer.x = (event.clientX / window.innerWidth) * 2 - 1;
            this.pointer.y = -(event.clientY / window.innerHeight) * 2 + 1;
        };
    }

    async mount() {
        const format = [1, 2, 3].includes(Number(this.canvas.dataset.format)) ? Number(this.canvas.dataset.format) : 1;
        const module = await sceneModules[format]();
        this.instance = new module.default(this.canvas, {
            color: labColors[this.canvas.dataset.lab] || labColors.tbl,
            lowPower: window.innerWidth < 760,
        });
        this.instance.mount();
        this.resizeObserver = new ResizeObserver(() => this.resize());
        this.resizeObserver.observe(this.canvas.parentElement);
        this.visibilityObserver = new IntersectionObserver(([entry]) => {
            this.visible = entry.isIntersecting;
            this.visible ? this.resume() : this.pause();
        }, { rootMargin: '120px' });
        this.visibilityObserver.observe(this.canvas);
        document.addEventListener('visibilitychange', () => document.hidden ? this.pause() : this.resume());
        window.addEventListener('pointermove', this.onPointerMove, { passive: true });
        this.resize();
    }

    resize() {
        const bounds = this.canvas.parentElement.getBoundingClientRect();
        this.instance?.resize(bounds.width, bounds.height, Math.min(devicePixelRatio, 1.75));
    }

    setLab(lab) { this.instance?.setLab(labColors[lab] || labColors.tbl); }
    setScrollProgress(progress) { this.instance?.setScrollProgress(progress); }

    tick = (time) => {
        if (!this.visible || document.hidden) return;
        const delta = Math.min((time - this.lastTime) / 1000, .05);
        this.lastTime = time;
        this.instance?.render(time / 1000, delta, this.pointer);
        this.raf = requestAnimationFrame(this.tick);
    };

    pause() {
        cancelAnimationFrame(this.raf);
        this.raf = 0;
        this.instance?.pause();
    }

    resume() {
        if (!this.visible || document.hidden || this.raf) return;
        this.instance?.resume();
        this.lastTime = performance.now();
        this.raf = requestAnimationFrame(this.tick);
    }

    destroy() {
        this.pause();
        this.resizeObserver?.disconnect();
        this.visibilityObserver?.disconnect();
        window.removeEventListener('pointermove', this.onPointerMove);
        this.instance?.destroy();
    }
}

export const mountWebglScenes = () => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    document.querySelectorAll('[data-webgl]').forEach((canvas) => {
        if (canvas.dataset.mounted) return;
        canvas.dataset.mounted = 'true';
        const manager = new SceneManager(canvas);
        manager.mount().catch(() => { canvas.style.display = 'none'; });
        window.addEventListener('pagehide', () => manager.destroy(), { once: true });
    });
};
