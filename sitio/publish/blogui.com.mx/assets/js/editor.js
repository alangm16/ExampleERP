// Plugin personalizado para auto-enlazar URLs pegadas
function AutoLinkPlugin(editor) {
    editor.model.document.on('change:data', () => {
        const changes = editor.model.document.differ.getChanges();
        
        for (const entry of changes) {
            if (entry.type === 'insert' && entry.name === '$text') {
                const insertedText = entry.position.textNode.data;
                const urlRegex = /(https?:\/\/[^\s]+)/g;
                
                if (urlRegex.test(insertedText)) {
                    editor.model.change(writer => {
                        const range = writer.createRangeOn(entry.position.textNode);
                        const linkCommand = editor.commands.get('link');
                        
                        // Aplicar el enlace al texto insertado
                        writer.setAttribute('linkHref', insertedText.match(urlRegex)[0], range);
                    });
                }
            }
        }
    });
}

// Template adapter actualizado - obtenido de docs ckEditor 
class CleverUploadAdapter {
    constructor(loader) {
        this.loader = loader;
        this.compressImage = globalThis.compressImage;
    }
    
    upload() {
        return this.loader.file
            .then(file => this.compressImage({file, maxWidth: 800, quality: 0.7}))
            .then(file => new Promise((resolve, reject) => {
                this._initRequest();
                this._initListeners(resolve, reject, file);
                this._sendRequest(file);
            }));
    }

    abort() {
        if (this.xhr) {
            this.xhr.abort();
        }
    }

    _initRequest() {
        const xhr = this.xhr = new XMLHttpRequest();
        xhr.open('POST', `${global_apiserver}/public/repository/upload/`, true);
        xhr.setRequestHeader('token',global_token);
        xhr.responseType = 'json';
    }

    _initListeners(resolve, reject, file) {
        const xhr = this.xhr;
        const loader = this.loader;
        const genericErrorText = `Couldn't upload file: ${file.name}.`;

        xhr.addEventListener('error', () => reject(genericErrorText));
        xhr.addEventListener('abort', () => reject());
        xhr.addEventListener('load', () => {
            const response = xhr.response;

            if (!response || response.error) {
                return reject(response && response.error ? response.error.message : genericErrorText);
            }

            // Solo hacer scroll si hay una imagen seleccionada
            var myElement = document.getElementById('editor');
            var h = myElement.getElementsByClassName("image ck-widget ck-widget_selected");
            if (h.length > 0) {
                myElement.scrollTop += h[0].offsetHeight;
            }
            console.log(response)
            resolve({
                default: `${global_reposerver}/public/${response.filename}`
            });
        });

        if (xhr.upload) {
            xhr.upload.addEventListener('progress', evt => {
                if (evt.lengthComputable) {
                    loader.uploadTotal = evt.total;
                    loader.uploaded = evt.loaded;
                }
            });
        }
    }

    _sendRequest(file) {
        const data = new FormData();
        data.append('myFile', file);
        this.xhr.send(data);
    }
}

function MyCustomUploadAdapterPlugin(editor) {
    editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
        return new CleverUploadAdapter(loader);
    };
}

function ElementoNoFocus(element) {
    return element.hasAttribute('data-no-focus');
}

// Función para convertir URLs en enlaces automáticamente
function setupAutoLinking(editor) {
    // Interceptar el evento de pegado
    editor.editing.view.document.on('paste', (evt, data) => {
        const content = data.dataTransfer.getData('text/plain');
        const urlRegex = /^(https?:\/\/[^\s]+)$/;
        
        if (urlRegex.test(content.trim())) {
            // Prevenir el comportamiento por defecto
            evt.stop();
            
            // Insertar como enlace
            editor.model.change(writer => {
                const selection = editor.model.document.selection;
                const position = selection.getFirstPosition();
                
                // Crear el elemento de enlace
                const linkElement = writer.createText(content, {
                    linkHref: content
                });
                
                // Insertar en la posición actual
                writer.insert(linkElement, position);
            });
        }
    }, { priority: 'high' });
    
    // También manejar escritura directa de URLs
    let typingTimer;
    editor.model.document.on('change:data', () => {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(() => {
            convertPlainUrlsToLinks(editor);
        }, 500);
    });
}

function convertPlainUrlsToLinks(editor) {
    const model = editor.model;
    const root = model.document.getRoot();
    const urlRegex = /(https?:\/\/[^\s]+)/g;
    
    model.change(writer => {
        const walker = writer.createRangeIn(root).getWalker({ ignoreElementEnd: true });
        
        for (const item of walker) {
            if (item.type === 'textProxy') {
                const text = item.item.data;
                const matches = [...text.matchAll(urlRegex)];
                
                if (matches.length > 0 && !item.item.hasAttribute('linkHref')) {
                    matches.reverse().forEach(match => {
                        const startOffset = match.index;
                        const endOffset = startOffset + match[0].length;
                        
                        const range = writer.createRange(
                            writer.createPositionAt(item.item.parent, item.item.startOffset + startOffset),
                            writer.createPositionAt(item.item.parent, item.item.startOffset + endOffset)
                        );
                        
                        writer.setAttribute('linkHref', match[0], range);
                    });
                }
            }
        }
    });
}

function iniciarEditor() {
    const elemento_editor = document.querySelector('#editor');
    let placeholder_editor = '';
    
    if (elemento_editor) {
        placeholder_editor = elemento_editor.getAttribute('data-placeholder') || '';
    }
    const isIOS = () => {
        const userAgent = navigator.userAgent;
        return /iPhone|iPad|iPod/i.test(userAgent) && 
               /AppleWebKit/i.test(userAgent) && 
               !/Chrome/i.test(userAgent) && 
               !/CriOS/i.test(userAgent) && 
               !/FxiOS/i.test(userAgent);
    };
    
    const iOS = isIOS();

    const editorConfig = {
        extraPlugins: [MyCustomUploadAdapterPlugin],
        startupFocus: !iOS,
        placeholder: placeholder_editor,
        toolbar: {
            items: [
                'heading',
                '|',
                'bold',
                'italic',
                '|',
                'link',
                '|',
                'uploadImage',
                '|',
                'bulletedList'
            ],
            shouldNotGroupWhenFull: true
        },
        balloonPanel: {
            position: 'top',
            withArrow: true,
            viewportOffset: 20
        },
        blockToolbar: {
            items: [
                'heading', 
                'bold', 'italic',
                '|', 'link',
                '|', 'uploadImage',
                '|', 'bulletedList',
            ],
            icon: `<svg id="more" viewBox="0 0 13 13" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.5 0C5.21442 0 3.95772 0.381218 2.8888 1.09545C1.81988 1.80968 0.986756 2.82484 0.494786 4.01256C0.00281636 5.20028 -0.125905 6.50721 0.124899 7.76809C0.375703 9.02896 0.994768 10.1872 1.90381 11.0962C2.81285 12.0052 3.97104 12.6243 5.23192 12.8751C6.49279 13.1259 7.79973 12.9972 8.98745 12.5052C10.1752 12.0132 11.1903 11.1801 11.9046 10.1112C12.6188 9.04229 13 7.78558 13 6.5C12.9981 4.77667 12.3127 3.12445 11.0941 1.90586C9.87556 0.687282 8.22334 0.00186392 6.5 0ZM6.5 11.9167C5.42869 11.9167 4.38143 11.599 3.49066 11.0038C2.5999 10.4086 1.90563 9.56264 1.49566 8.57287C1.08568 7.5831 0.978413 6.49399 1.18742 5.44326C1.39642 4.39253 1.91231 3.42737 2.66984 2.66984C3.42738 1.9123 4.39253 1.39642 5.44326 1.18741C6.49399 0.97841 7.58311 1.08568 8.57287 1.49565C9.56264 1.90563 10.4086 2.5999 11.0038 3.49066C11.599 4.38143 11.9167 5.42868 11.9167 6.5C11.9151 7.93611 11.3439 9.31294 10.3284 10.3284C9.31294 11.3439 7.93611 11.9151 6.5 11.9167ZM9.20834 6.5C9.20834 6.64366 9.15127 6.78143 9.04969 6.88302C8.9481 6.9846 8.81033 7.04167 8.66667 7.04167H7.04167V8.66667C7.04167 8.81033 6.9846 8.9481 6.88302 9.04968C6.78144 9.15127 6.64366 9.20833 6.5 9.20833C6.35634 9.20833 6.21857 9.15127 6.11699 9.04968C6.01541 8.9481 5.95834 8.81033 5.95834 8.66667V7.04167H4.33334C4.18968 7.04167 4.0519 6.9846 3.95032 6.88302C3.84874 6.78143 3.79167 6.64366 3.79167 6.5C3.79167 6.35634 3.84874 6.21857 3.95032 6.11698C4.0519 6.0154 4.18968 5.95833 4.33334 5.95833H5.95834V4.33333C5.95834 4.18967 6.01541 4.0519 6.11699 3.95032C6.21857 3.84874 6.35634 3.79167 6.5 3.79167C6.64366 3.79167 6.78144 3.84874 6.88302 3.95032C6.9846 4.0519 7.04167 4.18967 7.04167 4.33333V5.95833H8.66667C8.81033 5.95833 8.9481 6.0154 9.04969 6.11698C9.15127 6.21857 9.20834 6.35634 9.20834 6.5Z" fill="#C3C3C3"/>
                </svg>`
        },
        heading: {
            options: [
                { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                { model: 'heading1', view: 'h5', title: 'Título', class: 'ck-heading_heading1' },
            ]
        },
        typing: iOS ? {
            transforms: {
                include: ['text', 'insert', 'delete'],
                exclude: ['composition']
            },
            undoStep: 30
        } : undefined
    };

    BalloonEditor.create(elemento_editor, editorConfig)
    .then(editor => {
        window.editor = editor;
        const editorElemento = editor.sourceElement;

        // Configurar auto-enlazado
        setupAutoLinking(editor);

        // Inicializar corrector ortográfico si está disponible
        if (window.spellChecker && window.spellChecker.initialize) {
            window.spellChecker.initialize();
        }

        if (iOS) {
            editorElemento.style.fontSize = '16px';
            editorElemento.style.transform = 'translateZ(0)';
            
            editorElemento.addEventListener('focus', () => {
                document.body.style.position = 'fixed';
                document.body.style.width = '100%';
                document.body.style.top = `-${window.scrollY}px`;
            });
            
            editorElemento.addEventListener('blur', () => {
                const scrollY = Math.abs(parseInt(document.body.style.top || '0'));
                document.body.style.position = '';
                document.body.style.width = '';
                document.body.style.top = '';
                window.scrollTo(0, scrollY);
            });
        }
    })
    .catch(error => {
        console.error("Error al iniciar editor:", error);
    });
}

function createDinamicEditors(element, str) {
    BalloonEditor.create(element, {
        extraPlugins: [MyCustomUploadAdapterPlugin],
        startupFocus: true,
        toolbar: {
            items: [
                'bold',
                'italic',
                '|',
                'link',
                '|',
                'uploadImage',
                '|',
                'bulletedList'
            ],
            shouldNotGroupWhenFull: true
        },
        blockToolbar: {
            items: [        
                'bold', 'italic',
                '|', 'link',
                '|', 'uploadImage',
                '|', 'bulletedList',
            ],
            icon: `<svg id="more" viewBox="0 0 13 13"  xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.5 0C5.21442 0 3.95772 0.381218 2.8888 1.09545C1.81988 1.80968 0.986756 2.82484 0.494786 4.01256C0.00281636 5.20028 -0.125905 6.50721 0.124899 7.76809C0.375703 9.02896 0.994768 10.1872 1.90381 11.0962C2.81285 12.0052 3.97104 12.6243 5.23192 12.8751C6.49279 13.1259 7.79973 12.9972 8.98745 12.5052C10.1752 12.0132 11.1903 11.1801 11.9046 10.1112C12.6188 9.04229 13 7.78558 13 6.5C12.9981 4.77667 12.3127 3.12445 11.0941 1.90586C9.87556 0.687282 8.22334 0.00186392 6.5 0ZM6.5 11.9167C5.42869 11.9167 4.38143 11.599 3.49066 11.0038C2.5999 10.4086 1.90563 9.56264 1.49566 8.57287C1.08568 7.5831 0.978413 6.49399 1.18742 5.44326C1.39642 4.39253 1.91231 3.42737 2.66984 2.66984C3.42738 1.9123 4.39253 1.39642 5.44326 1.18741C6.49399 0.97841 7.58311 1.08568 8.57287 1.49565C9.56264 1.90563 10.4086 2.5999 11.0038 3.49066C11.599 4.38143 11.9167 5.42868 11.9167 6.5C11.9151 7.93611 11.3439 9.31294 10.3284 10.3284C9.31294 11.3439 7.93611 11.9151 6.5 11.9167ZM9.20834 6.5C9.20834 6.64366 9.15127 6.78143 9.04969 6.88302C8.9481 6.9846 8.81033 7.04167 8.66667 7.04167H7.04167V8.66667C7.04167 8.81033 6.9846 8.9481 6.88302 9.04968C6.78144 9.15127 6.64366 9.20833 6.5 9.20833C6.35634 9.20833 6.21857 9.15127 6.11699 9.04968C6.01541 8.9481 5.95834 8.81033 5.95834 8.66667V7.04167H4.33334C4.18968 7.04167 4.0519 6.9846 3.95032 6.88302C3.84874 6.78143 3.79167 6.64366 3.79167 6.5C3.79167 6.35634 3.84874 6.21857 3.95032 6.11698C4.0519 6.0154 4.18968 5.95833 4.33334 5.95833H5.95834V4.33333C5.95834 4.18967 6.01541 4.0519 6.11699 3.95032C6.21857 3.84874 6.35634 3.79167 6.5 3.79167C6.64366 3.79167 6.78144 3.84874 6.88302 3.95032C6.9846 4.0519 7.04167 4.18967 7.04167 4.33333V5.95833H8.66667C8.81033 5.95833 8.9481 6.0154 9.04969 6.11698C9.15127 6.21857 9.20834 6.35634 9.20834 6.5Z" fill="#C3C3C3"/>
                    </svg>`
        }
    })
    .then(editor => {
        window[str] = editor;
        
        setupAutoLinking(editor);
        
        editor.sourceElement.focus();
    });
}

window.createDinamicEditors = createDinamicEditors;
iniciarEditor();
window.iniciarEditor = iniciarEditor;