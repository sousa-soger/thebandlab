'use strict';

const feedback = document.querySelector('.feedback');
const message = text => { feedback.textContent = text; };
const node = (tag, text) => {
    const element = document.createElement(tag);
    if (text != null) element.textContent = text;
    return element;
};
function button(text, action) {
    const element = node('button', text);
    element.type = 'button';
    element.onclick = action;
    return element;
}
async function post(url, body) {
    const headers = {Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content};
    if (!(body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
        body = JSON.stringify(body);
    }
    const response = await fetch(url, {method:'POST',headers,body});
    const data = await response.json().catch(() => ({}));
    if (!response.ok) throw Error(data.errors ? Object.values(data.errors).flat().join('\n') : data.message || 'Unable to save. Reload and try again.');
    return data;
}
document.querySelectorAll('[data-open]').forEach(b => b.onclick = () => document.getElementById(b.dataset.open).showModal());
document.querySelectorAll('[data-close]').forEach(b => b.onclick = () => b.closest('dialog').close());
const search = document.querySelector('[data-search]');
if (search) search.oninput = () => document.querySelectorAll('.choices a').forEach(a => a.hidden = !a.textContent.toLowerCase().includes(search.value.toLowerCase()));
const order = document.querySelector('[data-order]');
if (order) order.onclick = async event => {
    const b = event.target.closest('button');
    if (!b) return;
    const row = b.closest('li');
    if (row) {
        const previous = row.previousElementSibling, next = row.nextElementSibling;
        if (b.dataset.step === '-1' && previous) previous.before(row);
        if (b.dataset.step === '1' && next) next.after(row);
        message('Order edited. Save a draft to preview.');
        return;
    }
    b.disabled = true;
    try {
        const data = await post(order.dataset.url, {action:b.dataset.orderAction,revision:Number(order.dataset.revision),ids:Array.from(order.querySelectorAll('li'), l => Number(l.dataset.id))});
        order.dataset.revision = data.revision;
        if (b.dataset.orderAction === 'publish') location.reload();
        else message('Order draft saved.');
    } catch (error) { message(error.message); } finally { b.disabled = false; }
};

const editor = document.getElementById('editor');
if (editor) initEditor(editor, window.workspaceData);
function initEditor(root, data) {
    const {kind,base,collection,storage} = root.dataset;
    let id = root.dataset.id, revision = Number(root.dataset.revision), manualSlug = id !== 'new', dirty = false, pending = 0;
    let tab = location.hash === '#detail' && kind !== 'image' ? 'detail' : 'listing';
    const form = document.getElementById('listing'), blocks = document.getElementById('sections');
    const frame = document.querySelector('iframe'), previewState = document.getElementById('preview-state');
    const templates = {hero:'Hero',story:'Story',facts:'Key figures',gallery:'Photo gallery',programme:'Programme or edition list',links:'Next steps'};
    const endpoint = action => base+'/'+kind+'/'+id+'/'+action;
    const changed = () => {dirty = true; previewState.textContent = 'Unsaved changes. Save a draft to update the preview.';};
    data.sections ??= [];
    data.sizes ??= [];
    data.position ??= 0;
    data.gallery_position ??= 0;
    data.gallery = Boolean(data.gallery);
    function field(parent, text, object, key, options={}) {
        const label = node('label', text);
        const element = node(options.options ? 'select' : options.long ? 'textarea' : 'input');
        if (options.options) for (const [value,name] of options.options) element.add(new Option(name,value));
        else if (!options.long) element.type = options.type || 'text';
        element.value = options.display ?? object[key] ?? '';
        if (element.type === 'checkbox') element.checked = Boolean(object[key]);
        if (options.disabled) element.disabled = true;
        element.oninput = () => {
            const value = element.type === 'checkbox' ? element.checked : element.type === 'number' ? Number(element.value) : element.value;
            object[key] = options.parse ? options.parse(value) : value;
            changed();
            options.change?.(object[key]);
        };
        label.append(element); parent.append(label);
        return element;
    }
    async function upload(file) {
        const payload = new FormData();
        payload.append('photo',file);
        return (await post(base+'/upload',payload)).path;
    }
    function photoInput(parent, labelText, multiple, onFiles) {
        const label = node('label',labelText), input = node('input');
        input.type='file'; input.multiple=multiple; input.accept='image/jpeg,image/png,image/webp';
        input.onchange = async () => {
            pending++; input.disabled = true;
            try {
                for (const file of input.files) { onFiles(await upload(file)); changed(); }
                message('Uploaded. Save the draft to preview.');
            } catch (error) {message(error.message);}
            finally { pending--; input.disabled=false; input.value=''; }
        };
        label.append(input); parent.append(label);
    }
    const imageUrl = path => path.startsWith('editorial/workspace/') ? base+'/media/'+path.split('/').pop() : storage+'/'+path;
    function imageField(parent,obj) {
        const box = node('div');
        const img = node('img'); img.alt='Selected image';
        const refresh = () => { img.hidden = !obj.image; if(obj.image) img.src=imageUrl(obj.image); };
        refresh(); box.append(img);
        photoInput(box,'Upload image',false,path=>{obj.image=path;refresh();});
        box.append(button('Clear image',()=>{obj.image=null;refresh();changed();})); parent.append(box);
    }
    function url() {
        document.getElementById('url-display').textContent = kind === 'image' ? 'Fixed image placement' : root.dataset.fixed === '1' ? '/sibocfest' :
            (kind==='product'?'/shop/products/':'/performances/')+(data.slug||'…');
    }
    if (kind === 'image') {imageField(form,data); field(form,'Image description',data,'alt');}
    else {
        field(form,kind==='product'?'Product name':'Title',data,'title',{change:value=>{
            if (!manualSlug) {
                data.slug=value.normalize('NFKD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');
                slug.value=data.slug;url();
            }
        }});
        const slug = field(form,'URL slug',data,'slug',{disabled:root.dataset.fixed==='1',change:()=>{manualSlug=true;url();}});
        imageField(form,data);
        field(form,'Subtitle',data,'subtitle'); field(form,'Description',data,'description',{long:true});
        if (kind==='product') {
            const price=field(form,'Price (RM)',data,'price_cents',{type:'number',display:((data.price_cents??0)/100).toFixed(2),parse:value=>Math.round(value*100)});
            price.step='.01';price.min='0';data.price_cents??=0;
            field(form,'Cover image description',data,'alt');
            field(form,'Category',data,'category');field(form,'Badge',data,'badge');
            field(form,'Sizes (comma separated)',data,'sizes',{display:data.sizes.join(', '),parse:value=>value.split(',').map(s=>s.trim()).filter(Boolean)});
        } else {
            field(form,'Supporting description',data,'sub_description',{long:true});
            field(form,'Display price',data,'price');
            field(form,'Include in Home Gallery',data,'gallery',{type:'checkbox'});
            field(form,'Gallery position',data,'gallery_position',{type:'number'});
            field(form,'Concert listing',data,'listing',{options:[['','Unlisted'],['upcoming','Upcoming'],['past','Past concerts']]});
            field(form,'Category',data,'category',{options:['','Production','Community','Festival','Exchange'].map(v=>[v,v||'Choose category'])});
            field(form,'Page layout',data,'template',{options:[['concert','Concert'],['festival','Festival']]});
        }
        field(form,'Listing position',data,'position',{type:'number'});
    }
    url();
    function controls(parent, list, index, render, duplicate=false) {
        const tools=node('div'); tools.className='actions';
        const move = step => {
            const j=index+step;if(j<0||j>=list.length)return;
            [list[index],list[j]]=[list[j],list[index]];changed();render();
        };
        tools.append(button('↑',()=>move(-1)),button('↓',()=>move(1)));
        if(duplicate)tools.append(button('Duplicate',()=>{list.splice(index+1,0,structuredClone(list[index]));changed();render();}));
        tools.append(button('Remove',()=>{list.splice(index,1);changed();render();}));
        parent.append(tools);
    }
    function galleryFields(box,section){
                    section.photos??=[];
                    photoInput(box,'Add gallery images',true,path=>{section.photos.push({image:path,alt:'',caption:''});renderBlocks();});
                    section.photos.forEach((photo,j)=>{
                        const line=node('div'), img=node('img');img.src=imageUrl(photo.image);img.alt=photo.alt||'';line.append(img);
                        field(line,'Caption',photo,'caption');field(line,'Image description',photo,'alt');
                        controls(line,section.photos,j,renderBlocks);box.append(line);
                    });
                }

    const copyLabels = {
        'acg-concert-0':['Breadcrumb','Subtitle','Title','Description'],
        'acg-concert-1':['First label','First value','Second label','Second value','Third label','Third value','Fourth label','Fourth value'],
        'acg-concert-2':['Marker','Title','Introduction','Description'],
        'acg-concert-4':['Marker','Title','First date and venue','First event','First description','Second date and venue','Second event','Second description','Third date and venue','Third event','Third description'],
        'acg-concert-5':['First subtitle','First title','First button','Second subtitle','Second title','Second button','Third subtitle','Third title','Third button'],
        'sibocfest-0':['Subtitle','Title','Description'],
        'sibocfest-1':['Subtitle','First value','First label','Second value','Second label','Third value','Third label','Fourth value','Fourth label'],
        'sibocfest-2':['Marker','Title','Introduction','Description','Supporting text'],
        'sibocfest-3':['Marker','Title','First edition','First description','Second edition','Second description','Third edition','Third description'],
        'sibocfest-4':['Marker','Title','Description'],
    };
    function renderBlocks() {
        blocks.replaceChildren();
        data.sections.forEach((section,index)=>{
            const box=node('details');box.className='block';box.open=true;
            const heading=node('summary', (index+1)+'. '+(section.heading || templates[section.type] || 'Section'));
            box.append(heading);
            field(box,section.type==='original'?'Editor section label':'Section title',section,'heading',{change:v=>heading.textContent=(index+1)+'. '+v});
            if(section.type==='original') {
                for(const [i,part] of (section.copy||[]).entries()) field(box,copyLabels[section.layout]?.[i] || 'Paragraph '+(i+1),part,'text',{long:true});
                if(['acg-concert-0','sibocfest-0'].includes(section.layout)){
                    imageField(box,section);field(box,'Hero image description',section,'alt');
                }
                if(section.layout==='acg-concert-3'){
                    box.append(node('p','Add a custom photo gallery to replace the five fixed image placements.'));
                    galleryFields(box,section);
                }
                if(section.layout==='sibocfest-0' || section.layout==='acg-concert-5'){
                    const festival=section.layout==='sibocfest-0';
                    section.links ??= festival ? [
                        {label:'[ Register interest for 2028 ]',url:'/sibocfest#register'},
                        {label:'[ With The Band Lab Japan ]',url:'/the-band-lab-japan'}
                    ] : ['/shop','/programmes#join','/book-us#enquiry'].map((url,i)=>({label:section.copy[i*3+2]?.text||'Details',url}));
                    section.links.forEach((link,i)=>{
                        if(festival)field(box,'Button '+(i+1)+' label',link,'label');
                        field(box,'Button '+(i+1)+' destination',link,'url');
                    });
                }
                if(section.layout==='sibocfest-4')box.append(node('p','Includes the festival registration form.'));
            } else {
                field(box,'Subtitle',section,'subtitle');field(box,'Description',section,'body',{long:true});
                if(['hero','photo','story'].includes(section.type)){
                    imageField(box,section);field(box,'Image caption',section,'caption');field(box,'Image description',section,'alt');
                }
                if(section.type==='gallery')galleryFields(box,section);
                if(['programme','facts','links'].includes(section.type)){
                    const links=section.type==='links', rows=links?(section.links??=[]):(section.facts??=[]);
                    rows.forEach((row,j)=>{
                        const line=node('div');field(line,links?'Button label':'Label',row,'label');
                        field(line,links?'Destination URL':'Value or description',row,links?'url':'value');
                        controls(line,rows,j,renderBlocks);box.append(line);
                    });
                    box.append(button(links?'Add button':'Add row',()=>{rows.push(links?{label:'',url:''}:{label:'',value:''});changed();renderBlocks();}));
                }
            }
            controls(box,data.sections,index,renderBlocks,true);blocks.append(box);
        });
        document.getElementById('add-section').textContent = data.sections.length?'Add section':'Add first section';
    }
    const picker=document.getElementById('templates');
    for(const [type,label] of Object.entries(templates)){
        const b=button(label,()=>{data.sections.push({type,heading:label});changed();renderBlocks();picker.close();blocks.lastElementChild.scrollIntoView({block:'nearest'});});
        const mini=node('span');mini.className='mini '+type;mini.setAttribute('aria-hidden','true');
        mini.append(node('i'),node('i'),node('i'));b.prepend(mini);document.getElementById('template-grid').append(b);
    }
    document.getElementById('add-section').onclick=()=>picker.showModal();
    renderBlocks();
    function refreshPreview() {
        if(id==='new'){frame.hidden=true;return;}
        const preview=new URL(endpoint('preview'),location.origin);
        preview.searchParams.set('surface',tab);preview.searchParams.set('collection',collection);
        preview.searchParams.set('revision',revision);
        if(kind==='image')preview.hash='placement-'+root.dataset.slot;
        else if(tab==='listing')preview.hash=collection==='gallery'?'photo-gallery':collection;
        frame.hidden=false;frame.src=preview;
        const a=document.getElementById('open-preview');a.hidden=false;a.href=preview;
        if(!dirty)previewState.textContent='Preview of the latest saved version.';
    }
    function tabs(next) {
        tab=next; document.querySelectorAll('[data-tab]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.tab===tab)));
        document.getElementById('listing').hidden=tab!=='listing';document.getElementById('detail').hidden=tab!=='detail';
        refreshPreview();
    }
    document.querySelectorAll('[data-tab]').forEach(b=>b.onclick=()=>tabs(b.dataset.tab));
    tabs(tab);
    function resize(){
        const width=document.getElementById('width').value==='mobile'?390:1100;
        const scale=Math.min(1,frame.parentElement.clientWidth/width);
        frame.style.width=width+'px';frame.style.height=(640/scale)+'px';frame.style.transform='scale('+scale+')';
        frame.parentElement.style.height=frame.hidden?'0':'640px';frame.parentElement.style.overflow='hidden';
    }
    frame.onload=resize; new ResizeObserver(resize).observe(frame.parentElement);document.getElementById('width').onchange=resize;
    async function save(action) {
        if(pending){message('Wait for the image uploads to finish.');return;}
        const buttons=[document.getElementById('save-draft'),document.getElementById('publish')];
        buttons.forEach(b=>b.disabled=true);
        const isNew=id==='new';
        try {
            const response=await post(endpoint('save'),{...data,revision,action});
            id=response.id;revision=response.revision;dirty=false;
            if(isNew && kind!=='image')tab='detail';
            history.replaceState(null,'',endpoint('edit')+'?collection='+collection+'#'+tab);
            if(kind!=='image')root.querySelector('h1').textContent=data.title;
            message(action==='publish'?'Published to the website.':'Draft saved.');tabs(tab);
        } catch(error){message(error.message);}finally{buttons.forEach(b=>b.disabled=false);}
    }
    document.getElementById('save-draft').onclick=()=>save('draft');document.getElementById('publish').onclick=()=>save('publish');
    window.addEventListener('beforeunload',e=>{if(dirty){e.preventDefault();e.returnValue='';}});
}
