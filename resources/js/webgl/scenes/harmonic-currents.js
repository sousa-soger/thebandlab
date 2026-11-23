import * as THREE from 'three';
import SceneBase from './scene-base';

export default class HarmonicCurrents extends SceneBase {
    mount() {
        this.color = new THREE.Color(this.options.color);
        this.lines = new THREE.Group();
        const count = this.options.lowPower ? 14 : 26;
        for (let row = 0; row < count; row += 1) {
            const points = [];
            for (let index = 0; index < 110; index += 1) {
                const x = (index / 109 - .5) * 13;
                points.push(new THREE.Vector3(x, (row / (count - 1) - .5) * 7, 0));
            }
            const geometry = new THREE.BufferGeometry().setFromPoints(points);
            geometry.userData.row = row;
            const material = new THREE.LineBasicMaterial({ color: this.color, transparent: true, opacity: .11 + (row % 5) * .018 });
            this.lines.add(new THREE.Line(geometry, material));
        }
        this.scene.add(this.lines);
    }

    render(time, delta, pointer) {
        if (this.paused) return;
        this.lines.children.forEach((line, row) => {
            const positions = line.geometry.attributes.position;
            for (let index = 0; index < positions.count; index += 1) {
                const x = positions.getX(index);
                const wave = Math.sin(x * .72 + time * .55 + row * .28) * .16 + Math.sin(x * .22 - time * .32) * .1;
                positions.setZ(index, wave * 2 + pointer.x * .08);
                positions.setY(index, (row / (this.lines.children.length - 1) - .5) * 7 + wave);
            }
            positions.needsUpdate = true;
        });
        this.lines.rotation.z += (pointer.x * .025 - this.lines.rotation.z) * Math.min(delta * 2, 1);
        this.camera.position.y += (pointer.y * .2 - this.camera.position.y) * Math.min(delta * 1.5, 1);
        this.renderer.render(this.scene, this.camera);
    }
}
