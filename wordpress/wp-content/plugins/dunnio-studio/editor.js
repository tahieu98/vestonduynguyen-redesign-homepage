(() => {
  "use strict";
  const names = {
    hero:"Banner", looks:"Bộ sưu tập", process:"Quy trình", fabrics:"Chất liệu",
    gallery:"Thư viện ảnh", reviews:"Đánh giá", showrooms:"Showroom", journal:"Bài viết mới",
    feature:"Văn bản và media", cards:"Nhóm thẻ", service:"Các bước"
  };
  const fields = {
    hero:["title"], looks:["title","label","url"], process:["tag","title","label","url"],
    fabrics:["title","label","url"], gallery:["title"], reviews:["title","label","url"],
    showrooms:["title","label","url"], journal:["title","label","url"],
    feature:["tag","title","body","media","alt","ratio","layout","label","url"],
    cards:["title"], service:["title","media","alt"]
  };
  const items = {
    hero:["title","body","media","alt","label","url"],
    looks:["tag","title","body","media","alt","label","url"],
    process:["title","body","media","alt"], fabrics:["tag","title","code","body","tags","media","alt","url"],
    gallery:["media","alt"], cards:["title","body","media","alt","label","url"], service:["title","body"]
  };
  const labels={tag:"Nhãn",title:"Tiêu đề",body:"Nội dung",alt:"Mô tả ảnh / video",ratio:"Tỷ lệ khung",layout:"Vị trí media",
    label:"Chữ trên liên kết",url:"Đường dẫn",code:"Mã vải",tags:"Từ khóa, cách nhau bằng dấu phẩy",start:"Bắt đầu",end:"Kết thúc",hidden:"Tạm ẩn"};
  const options={ratio:{"16/9":"16:9","4/5":"4:5","1/1":"1:1","3/2":"3:2","9/16":"9:16","21/9":"21:9"},
    layout:{left:"Bên trái",right:"Bên phải",wide:"Toàn chiều ngang"}};
  function el(tag,parent,text,cls) {
    const node=document.createElement(tag);
    if(text) node.textContent=text;
    if(cls) node.className=cls;
    parent.append(node);
    return node;
  }
  function action(parent,text,click,label=text) {
    const b=el("button",parent,text,"button");
    b.type="button";
    b.title=label;
    b.setAttribute("aria-label",label);
    b.onclick=click;
    return b;
  }
  function init(panel) {
    const data=panel.previousElementSibling;
    const rows=JSON.parse(data.value);
    const images=JSON.parse(panel.dataset.images);
    const home=panel.dataset.home==="1";
    const opened=new Set();
    function sync() {
      data.value=JSON.stringify(rows);
      data.dispatchEvent(new Event("change",{bubbles:true}));
    }
    function media(box,row,type) {
      const wrap=el("div",box,"","dn-media");
      function preview() {
        wrap.replaceChildren();
        const src=row.media?images[row.media]:(row.inherit && images.inherit || images[row.asset]);
        if(src) {
          const video=/\.(mp4|mov|webm|m4v|ogv)(\?|$)/i.test(src);
          const file=el(video?"video":"img",wrap);
          if(video) file.controls=true;
          file.src=src;
          if(row.ratio) file.style.aspectRatio=row.ratio;
        }
        const types=["feature","hero"].includes(type)?["image","video"]:["image"];
        action(wrap,types.length===2?"Chọn ảnh / video":"Chọn ảnh",()=>{
          const picker=wp.media({title:"Thư viện media",multiple:false,library:{type:types}});
          picker.on("open",()=>picker.content.mode("browse"));
          picker.on("select",()=>{
            const file=picker.state().get("selection").first().toJSON();
            row.media=file.id;
            images[file.id]=file.url;
            row.alt=file.alt || file.title || "";
            render();
          });
          picker.open();
        });
        if(src) action(wrap,row.media && (row.asset || row.inherit)?"Khôi phục ảnh gốc":"Gỡ media",()=>{
          if(row.media) delete row.media;
          else { delete row.asset; delete row.inherit; }
          row.alt="";
          render();
        });
      }
      preview();
    }
    function field(box,row,key,type) {
      if(key==="media") return media(box,row,type);
      const label=el("label",box,labels[key],"dn-"+key);
      const control=el(options[key]?"select":["body","title"].includes(key)?"textarea":"input",label);
      if(options[key]) for(const [v,t] of Object.entries(options[key])) el("option",control,t).value=v;
      if(key==="start" || key==="end") control.type="datetime-local";
      if(key==="hidden") { control.type="checkbox";control.checked=!!row.hidden; }
      else control.value=row[key] || (options[key]?Object.keys(options[key])[0]:"");
      if(row.inherit && type==="hero") control.placeholder="Dùng nội dung trang nếu để trống";
      if(key==="url") control.placeholder="/vest-nam/ hoặc https://…";
      control.oninput=()=>{
        row[key]=key==="hidden"?control.checked:control.value;
        if(key==="ratio") {
          const file=box.querySelector(".dn-media img,.dn-media video");
          if(file) file.style.aspectRatio=control.value;
        }
        const end=box.querySelector(".dn-end input");
        end.setCustomValidity(row.start && row.end && row.start>=row.end?"Kết thúc phải sau khi bắt đầu":"");
        sync();
        if (key==="title" || key==="hidden" || key==="start" || key==="end") {
          const detail=box.parentElement;
          const nested=detail.parentElement.parentElement.tagName==="DETAILS";
          const heading=nested?(row.title || row.alt || "Mục"):(names[type]+(row.title?" · "+row.title:""));
          detail.querySelector("summary").textContent=(row.hidden?"[Ẩn] ":"")+heading+(row.start || row.end?" · ◷":"");
        }
      };
    }
    function list(parent,entries,group="") {
      entries.forEach((row,index)=>{
        const type=group || row.type;
        const shell=el("div",parent,"","dn-unit");
        const detail=el("details",shell);
        detail.open=opened.has(row);
        detail.ontoggle=()=>{if(detail.isConnected) detail.open?opened.add(row):opened.delete(row);};
        const title=group?(row.title || row.alt || "Mục "+(index+1)):names[type]+(row.title?" · "+row.title:"");
        el("summary",detail,(row.hidden?"[Ẩn] ":"")+title+(row.start || row.end?" · ◷":""));
        if(row.inherit && group==="hero") el("p",detail,"Kế thừa tiêu đề, nội dung và ảnh đại diện khi để trống.");
        const box=el("div",detail,"","dn-fields");
        for(const key of [...(group?items[type]:fields[type]),"start","end","hidden"]) field(box,row,key,type);
        if(!group && items[type]) {
          row.items ||= [];
          list(detail,row.items,type);
          action(detail,"+ Thêm mục",()=>{
            const child={};
            row.items.push(child); opened.add(child); render();
          });
        }
        const bar=el("div",shell,"","dn-order");
        function move(by) {
          entries.splice(index,1);
          entries.splice(index+by,0,row);
          render();
        }
        const fixed=!group && type==="hero";
        action(bar,"↑",()=>move(-1),"Di chuyển lên").disabled=fixed || !index || (!group && entries[index-1]?.type==="hero");
        action(bar,"↓",()=>move(1),"Di chuyển xuống").disabled=fixed || index===entries.length-1;
        action(bar,"×",()=>{
          if(confirm("Xóa "+title+"?")) {entries.splice(index,1);render();}
        },"Xóa mục");
      });
    }
    const originals=JSON.parse(panel.dataset.defaults || "[]");
    function render() {
      panel.replaceChildren();
      list(panel,rows);
      const add=el("div",panel,"","dn-add");
      const select=el("select",add);
      select.setAttribute("aria-label","Loại khối mới");
      for(const type of ["feature","cards","service"]) el("option",select,names[type]).value=type;
      if(home) for(const row of originals) if(row.type!=="feature" && !rows.some(r=>r.type===row.type)) el("option",select,names[row.type]).value=row.type;
      action(add,"+ Thêm khối",()=>{
        const row=["feature","cards","service"].includes(select.value)?{type:select.value}:structuredClone(originals.find(r=>r.type===select.value));
        row.type==="hero"?rows.unshift(row):rows.push(row);
        opened.add(row);
        render();
        [...panel.querySelectorAll(":scope > .dn-unit")][rows.indexOf(row)].scrollIntoView({block:"nearest"});
      });
      sync();
    }
    render();
  }
  function mount() {
    document.querySelectorAll(".dn-editor:not([data-mounted])").forEach(panel=>{
      panel.dataset.mounted="true";
      init(panel);
    });
  }
  mount();
  if(!document.querySelector(".dn-editor")) {
    const observer=new MutationObserver(()=>{mount();if(document.querySelector(".dn-editor")) observer.disconnect();});
    observer.observe(document.body,{subtree:true,childList:true});
  }
})();
