function tinymce_init_callback(editor) {
    editor.remove();

    tinymce.init({
        selector: 'textarea.richTextBox',
        base_url: $('meta[name="assets-path"]').attr('content')+'?path=js/',
        skin: 'oxide',
        min_height: 600,
        resize: true,
        plugins: 'link image code table lists',
        extended_valid_elements : 'input[id|name|value|type|class|style|required|placeholder|autocomplete|onclick], iframe[src|width|height|name|align], embed[width|height|name|flashvars|src|bgcolor|align|play|loop|quality|allowscriptaccess|type|pluginspage]',
        relative_urls: false, // Necessary so uploaded images don't get a relative path but an URL instead.
        remove_script_host: false,
        file_picker_types: 'image',
        file_picker_callback: (callback, value, meta) => {
            if (meta.filetype == 'image') {
                var input = document.createElement('input');
                input.setAttribute('type', 'file');
                input.setAttribute('accept', 'image/*');

                input.onchange = function () {
                    var formdata = new FormData();
                    formdata.append('image', this.files[0]);
                    formdata.append('type_slug', $('#upload_type_slug').val());
                    // Show loader
                    $('#voyager-loader').css('z-index', 10000);
                    $('#voyager-loader').fadeIn();
                    $.ajax({
                        type: 'post',
                        url: $('#upload_url').val(),
                        data: formdata,
                        enctype: 'multipart/form-data',
                        processData: false,
                        contentType: false,
                        cache: false,
                    })
                        .done((result) => {
                            callback(result);
                        })
                        .always(() => {
                            $('#voyager-loader').fadeOut();
                            $('#voyager-loader').css('z-index', 99);
                        });
                }

                input.click();
            }
        },
        toolbar: 'styles | bold italic underline | forecolor backcolor | alignleft aligncenter alignright | bullist numlist outdent indent | link image table | code | customInsertButton insertIframe',
        image_caption: true,
        image_title: true,
        setup: (editor) => {
            editor.ui.registry.addToggleButton('customInsertButton', {
                icon: 'highlight',
                tooltip: 'Highlight',
                onAction: () => {
                    const selectedContent = editor.selection.getContent();
                    const selection = editor.selection.getNode();

                    if (selection.closest('.highlight')) {
                        // If already highlighted, remove the highlight
                        const text = selection.textContent;
                        editor.dom.replace(editor.dom.create('text', null, text), selection);
                    } else {
                        // If not highlighted, add highlight
                        if (selectedContent) {
                            editor.selection.setContent(
                                `<span class="highlight">${selectedContent}</span>`
                            );
                        } else {
                            editor.insertContent('<span class="highlight">highlighting text</span>');
                        }
                    }
                },
                onSetup: (api) => {
                    editor.on('NodeChange', () => {
                        const node = editor.selection.getNode();
                        api.setActive(!!node.closest('.highlight'));
                    });
                }
            });

            editor.ui.registry.addButton('insertIframe', {
                icon: 'iframe',
                tooltip: 'Insert iframe',
                onAction: () => {
                    editor.windowManager.open({
                        title: 'Insert Iframe',
                        body: {
                            type: 'panel',
                            items: [
                                {
                                    type: 'input',
                                    name: 'url',
                                    label: 'Iframe URL',
                                    placeholder: 'https://example.com',
                                    inputMode: 'url'
                                },
                                {
                                    type: 'input',
                                    name: 'width',
                                    label: 'Width',
                                    placeholder: 'e.g., 600 or 100%',
                                    inputMode: 'numeric'
                                },
                                {
                                    type: 'input',
                                    name: 'height',
                                    label: 'Height',
                                    placeholder: 'e.g., 400 or 100%',
                                    inputMode: 'numeric'
                                }
                            ]
                        },
                        buttons: [
                            {
                                type: 'cancel',
                                text: 'Cancel'
                            },
                            {
                                type: 'submit',
                                text: 'Insert',
                                primary: true
                            }
                        ],
                        onSubmit: (api) => {
                            const data = api.getData();
                            if (!data.url) {
                                alert('Please enter a valid URL');
                                return;
                            }

                            // Add https:// if no protocol is specified
                            let url = data.url;
                            if (!/^https?:\/\//i.test(url)) {
                                url = 'https://' + url;
                            }

                            // Build iframe HTML with provided dimensions
                            const width = data.width ? ` width="${data.width}"` : '';
                            const height = data.height ? ` height="${data.height}"` : '';
                            const iframe = `<iframe src="${url}"${width}${height} frameborder="0" allowfullscreen style="border:0; max-width: 100%;"></iframe>`;

                            editor.insertContent(iframe);
                            api.close();
                        }
                    });
                }
            }
            );
        },
        content_style: '.highlight {background-color: yellow}'
    });
}
