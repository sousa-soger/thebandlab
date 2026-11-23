import * as THREE from 'three';
import SceneBase from './scene-base';

export default class StageAtmosphere extends SceneBase {
    mount() {
        this.color = new THREE.Color(this.options.color);
        this.beams = new THREE.Group();
        const beamGeometry = new THREE.ConeGeometry(1.2, 8, 4, 1, true);
        for (let index = 0; index < 6; index += 1) {
            const material = new THREE.MeshBasicMaterial({ color: this.color, transparent: true, opacity: .035 + index * .007, side: THREE.DoubleSide, depthWrite: false });
            const beam = new THREE.Mesh(beamGeometry, material);
            beam.position.set((index - 2.5) * 1.6, 1.8, -2 + index * .3);
            beam.rotation.z = Math.PI + (index - 2.5) * .06;
            this.beams.add(beam);
        }
        this.scene.add(this.beams);

        const count = this.options.lowPower ? 240 : 620;
        const points = new Float32Array(count * 3);
        for (let index = 0; index < count; index += 1) {
            points[index * 3] = (Math.random() - .5) * 14;
            points[index * 3 + 1] = (Math.random() - .5) * 8;
            points[index * 3 + 2] = (Math.random() - .5) * 7;
        }
        const geometry = new THREE.BufferGeometry();
        geometry.setAttribute('position', new THREE.BufferAttribute(points, 3));
        const material = new THREE.PointsMaterial({ color: this.color, size: .018, transparent: true, opacity: .4, depthWrite: false });
        this.dust = new THREE.Points(geometry, material);
        this.scene.add(this.dust);
        this.camera.position.z = 8.5;
    }

    render(time, delta, pointer) {
        if (this.paused) return;
        this.beams.children.forEach((beam, index) => {
            beam.rotation.y = Math.sin(time * .18 + index) * .12 + pointer.x * .04;
            beam.material.opacity = .035 + (Math.sin(time * .5 + index) + 1) * .009;
        });
        this.dust.rotation.y = time * .018;
        this.dust.position.y = Math.sin(time * .12) * .18 + pointer.y * .08;
        this.renderer.render(this.scene, this.camera);
    }
}
