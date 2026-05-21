tinymce.PluginManager.add('customUploadFile', (editor, url) => {
    const openDialog = () => editor.windowManager.open({
        title : 'Insert/Edit File',
        body : {
            type : 'panel',
            items: [
                {
                    type: 'urlinput',
                    name: 'fileUrl', 
                    label: 'File',
                    picker_text: 'Find local files',
                },
                {
                    type:'input',
                    name:'fileTextDisplay',
                    label:'Text to display',
                },
                {
                    type: 'input',
                    name:'fileTitle',
                    label:'Title',
                },
                {
                    type: 'listbox',
                    name: 'fileViewOption',
                    label: 'Open link in...',
                    enabled: true, 
                    items: [
                        { text: 'Current window', value: 'this' },
                        { text: 'New window', value: '_blank' },
                    ],
                }
            ],
        },
        buttons:[
            {
                type:'cancel',
                text:'Cancel',
            },
            {
                type:'submit',
                text:'Save',
                buttonType:'primary',
            }
        ],
        onSubmit: (api) => {
            const data = api.getData();
            console.log("Data yang diterima:", data);
            let editor = tinymce.activeEditor;
            let selectedNode = editor.selection.getNode();
            if (selectedNode.nodeName === "A") {
                selectedNode.setAttribute("href", data.fileUrl.value);
                selectedNode.setAttribute("title", data.fileTitle);
                selectedNode.setAttribute("data-mce-href", data.fileUrl.value);
                if (data.fileViewOption === "_blank") {
                    selectedNode.setAttribute("target", "_blank");
                    selectedNode.setAttribute("rel", "noopener");
                } else {
                    selectedNode.removeAttribute("target");
                    selectedNode.removeAttribute("rel");
                }
            } else {
                let linkAttributes = `href="${data.fileUrl.value}" title="${data.fileTitle}" target="iframe_a" data-mce-href="${data.fileUrl.value}" data-mce-selected="inline-boundary"`;
                if (data.fileViewOption === "_blank") {
                    linkAttributes += ` target="_blank" rel="noopener"`;
                }
                editor.execCommand('InsertHTML', false, 
                    `
                        <iframe type="application/pdf" src="${data.fileUrl.value}" name="iframe_a" width="100%" height="300px" style="border:none;" title="${data.fileTextDisplay}"></iframe>
                        <br><a ${linkAttributes}>${data.fileTextDisplay}</a>

                    `
                );
            }
            api.close();
        },
        onChange: (api) => {
            let data = api.getData();
            console.log('dataRetrived',data);
            if(data.fileUrl.value){
                let fileName = decodeURIComponent(data.fileUrl.value.split('/').pop());
                let fileDisplay = data.fileTextDisplay;
                // console.log('filename',fileName);
                // console.log('display', fileDisplay);
                api.setData({ fileTextDisplay: fileName });
            }
        },
    });
    editor.ui.registry.addButton('customUploadFile', {
        icon: 'new-document',
        tooltip: 'Insert/edit file',
        onAction: function() {
            openDialog();
        }
    });
    editor.ui.registry.addMenuItem('customUploadFile', {
        text: 'Insert/edit file',
        icon: 'new-document',
        onAction: () => {
            openDialog();
        }
    });
    return {
        getMetadata:()=>({
            name: 'Insert/edit file',
        })
    }
});