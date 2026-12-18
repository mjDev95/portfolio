const SVG_NS = 'http://www.w3.org/2000/svg';
const MASK_REGION = { x: -2000, y: -2000, width: 6000, height: 6000 };

function cloneShapeWithTransform(shape, linesMaster, fill) {
    const clone = shape.cloneNode(false);
    clone.setAttribute('style', `fill:${fill};stroke:none;`);
    clone.removeAttribute('class');

    const source = shape.parentElement;
    if (!source || source === linesMaster) {
        return { node: clone, shape: clone };
    }

    const wrapper = document.createElementNS(SVG_NS, 'g');
    const transform = source.getAttribute('transform');
    if (transform) {
        wrapper.setAttribute('transform', transform);
    }
    wrapper.appendChild(clone);

    return { node: wrapper, shape: clone };
}

/**
 * Builds an SVG <mask> on the solid brand artwork for the upper-hair subtraction effect.
 * Positive hair circles ([data-hair-mask="add"]) reveal the hair silhouette as they grow,
 * while negative circles ([data-hair-mask="sub"]) carve out the concave top edges without
 * leaving stroke seams. A full-frame rect completes the rest of the face in Phase 2.
 *
 * @param {Element} layer .hero-curtain-layer element
 * @param {string} uid Unique mask id
 * @returns {{ entries: Array<{line: Element, maskShape: Element, role: 'add'|'sub'}>, completeRect: Element, destroy: () => void } | null}
 */
export function buildHairSubtractMask(layer, uid) {
    const linesMaster = layer.querySelector('.brand-vector-lines .svg-lines-master-group');
    const solidSvg = layer.querySelector('.brand-vector-solid');
    const solidMaster = solidSvg?.querySelector('.svg-solid-master-group');

    if (!linesMaster || !solidSvg || !solidMaster) {
        return null;
    }

    const defs = document.createElementNS(SVG_NS, 'defs');
    const mask = document.createElementNS(SVG_NS, 'mask');
    mask.setAttribute('id', uid);
    mask.setAttribute('maskUnits', 'userSpaceOnUse');
    mask.setAttribute('x', MASK_REGION.x);
    mask.setAttribute('y', MASK_REGION.y);
    mask.setAttribute('width', MASK_REGION.width);
    mask.setAttribute('height', MASK_REGION.height);

    const completeRect = document.createElementNS(SVG_NS, 'rect');
    completeRect.setAttribute('x', MASK_REGION.x);
    completeRect.setAttribute('y', MASK_REGION.y);
    completeRect.setAttribute('width', MASK_REGION.width);
    completeRect.setAttribute('height', MASK_REGION.height);
    completeRect.setAttribute('fill', '#fff');
    completeRect.style.opacity = '0';

    const addGroup = document.createElementNS(SVG_NS, 'g');
    const subGroup = document.createElementNS(SVG_NS, 'g');
    const entries = [];

    linesMaster.querySelectorAll('[data-hair-mask], [data-face-mask], [data-glasses-mask]').forEach((group) => {
        let section = 'face';
        let attr = 'data-face-mask';
        if (group.hasAttribute('data-hair-mask')) {
            section = 'hair';
            attr = 'data-hair-mask';
        } else if (group.hasAttribute('data-glasses-mask')) {
            section = 'glasses';
            attr = 'data-glasses-mask';
        }

        const role = group.getAttribute(attr);
        const shape = group.querySelector('ellipse, circle, rect, path');
        if (!shape || (role !== 'add' && role !== 'sub')) {
            return;
        }

        const cloned = cloneShapeWithTransform(shape, linesMaster, role === 'add' ? '#fff' : '#000');
        (role === 'add' ? addGroup : subGroup).appendChild(cloned.node);

        entries.push({
            line: shape,
            maskShape: cloned.shape,
            role,
            section,
        });
    });

    if (!entries.length) {
        return null;
    }

    mask.appendChild(completeRect);
    mask.appendChild(addGroup);
    mask.appendChild(subGroup);
    defs.appendChild(mask);
    solidSvg.insertBefore(defs, solidSvg.firstChild);
    solidMaster.setAttribute('mask', `url(#${uid})`);

    return {
        entries,
        completeRect,
        destroy() {
            solidMaster.removeAttribute('mask');
            defs.remove();
        },
    };
}
