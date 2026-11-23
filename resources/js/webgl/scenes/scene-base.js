import * as THREE from 'three';

export default class SceneBase {
    constructor(canvas, options = {}) {
        this.canvas = canvas;
        this.options = options;
        this.scene = new THREE.Scene();
        this.camera = new THREE.PerspectiveCamera(42, 1, .1, 100);
        this.camera.position.set(0, 0, 8);
        this.renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: !options.lowPower, powerPreference: 'high-performance' });
        this.renderer.setClearColor(0x000000, 0);
        this.renderer.outputColorSpace = THREE.SRGBColorSpace;
        this.scrollProgress = 0;
        this.paused = false;
    }

    mount() {}
    resize(width, height, pixelRatio) {
        this.camera.aspect = width / Math.max(height, 1);
        this.camera.updateProjectionMatrix();
        this.renderer.setPixelRatio(pixelRatio);
        this.renderer.setSize(width, height, false);
    }
    setLab(color) { this.color?.set(color); }
    setScrollProgress(progress) { this.scrollProgress = progress; }
    pause() { this.paused = true; }
    resume() { this.paused = false; }
    render() {}
    destroy() {
        this.scene.traverse((item) => {
            item.geometry?.dispose();
            if (Array.isArray(item.material)) item.material.forEach((material) => material.dispose());
            else item.material?.dispose();
        });
        this.renderer.dispose();
    }
}
