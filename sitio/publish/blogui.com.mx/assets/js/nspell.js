import nspell from "https://cdn.jsdelivr.net/npm/nspell@2.1.5/+esm";
import dictionary from "../dictionary-es/index.js";

// Inicializar el corrector ortográfico
let spell = null;
let palabrasIgnoradas = new Set();
let erroresActuales = new Map(); // Para rastrear errores actuales
let isSpellCheckerReady = false;

// Cargar el diccionario de forma asíncrona
async function initializeSpellChecker() {
    try {
        spell = nspell(dictionary);
        isSpellCheckerReady = true;
        console.log('Corrector ortográfico inicializado correctamente');
        
        // Cargar palabras ignoradas del localStorage
        const saved = localStorage.getItem('palabrasIgnoradas');
        if (saved) {
            const savedArray = JSON.parse(saved);
            palabrasIgnoradas = new Set(savedArray);
        }
        
        // Inicializar el corrector en el editor si ya está disponible
        if (window.editor) {
            initializeEditorSpellChecker();
        }
    } catch (error) {
        console.error('Error al inicializar el corrector ortográfico:', error);
    }
}

let isApplyingVisualMarking = false;
let isUserTyping = false;
let typingTimeout = null;
let spellCheckDebounceTimeout = null;
let contextMenuListenerAttached = false;

function initializeEditorSpellChecker() {
    if (!window.editor || !isSpellCheckerReady) return;
    
    window.editor.model.document.on('change:data', () => {
        if (isSpellCheckerReady && !isApplyingVisualMarking) {
            isUserTyping = true;
            
            clearTimeout(typingTimeout);
            clearTimeout(spellCheckDebounceTimeout);
            
            typingTimeout = setTimeout(() => {
                isUserTyping = false;
            }, 400);
            
            spellCheckDebounceTimeout = setTimeout(() => {
                if (!isUserTyping) {
                    checkSpelling();
                }
            }, 1200);
        }
    });
    
    window.editor.editing.view.document.on('change:isFocused', (evt, name, isFocused) => {
        if (!isFocused && isSpellCheckerReady && !isApplyingVisualMarking) {
            clearTimeout(spellCheckDebounceTimeout);
            setTimeout(() => {
                checkSpelling();
            }, 500);
        }
    });
    
    // Listener para click derecho en el editor para mostrar sugerencias de palabras con error
    // Solo agregarlo una vez
    if (!contextMenuListenerAttached) {
        const editorElement = window.editor.sourceElement;
        if (editorElement) {
            editorElement.addEventListener('contextmenu', (e) => {
                const overlay = document.getElementById('spell-checker-overlay');
                if (!overlay) return;
                
                const clickX = e.clientX;
                const clickY = e.clientY;
                
                // Buscar si el click derecho está sobre algún marcador de error
                const markers = overlay.querySelectorAll('.spell-error-mark');
                for (const marker of markers) {
                    const rect = marker.getBoundingClientRect();
                    if (clickX >= rect.left && clickX <= rect.right && 
                        clickY >= rect.top && clickY <= rect.bottom) {
                        e.preventDefault();
                        e.stopPropagation();
                        
                        const word = marker._word;
                        const error = marker._error;
                        if (word && error) {
                            showWordSuggestions(word, error.suggestions, marker);
                        }
                        return;
                    }
                }
            });
            contextMenuListenerAttached = true;
        }
    }
    
    let scrollTimeout;
    window.addEventListener('scroll', () => {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            if (document.getElementById('spell-checker-overlay') && !isUserTyping) {
                repositionExistingMarkers();
            }
        }, 100);
    });
    
    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            if (document.getElementById('spell-checker-overlay') && !isUserTyping) {
                repositionExistingMarkers();
            }
        }, 200);
    });
}

// Función principal para verificar ortografía
function checkSpelling() {
    if (!window.editor || !isSpellCheckerReady || isUserTyping) return;
    
    const htmlContent = window.editor.getData();
    if (!htmlContent || htmlContent.trim() === '') {
        clearAllErrors();
        return;
    }
    
    erroresActuales.clear();
    
    const parser = new DOMParser();
    const doc = parser.parseFromString(htmlContent, 'text/html');
    const textNodes = getTextNodes(doc.body);
    
    let errorCount = 0;
    const errors = [];
    const MAX_ERRORS = 50;
    
    for (const node of textNodes) {
        if (errorCount >= MAX_ERRORS) break;
        
        const text = node.textContent;
        const words = text.split(/(\s+|[.,\/#!$%\^&\*;:{}=\-_`~()""""¿?''¡!+0-9\u201C\u201D\u2018\u2019\u00AB\u00BB\u2039\u203A]+)/);
        
        for (const word of words) {
            if (errorCount >= MAX_ERRORS) break;
            
            const cleanWord = cleanText(word);
            if (cleanWord && cleanWord.length > 2 && !palabrasIgnoradas.has(cleanWord.toLowerCase())) {
                if (!spell.correct(cleanWord)) {
                    const suggestions = getImprovedSuggestions(cleanWord);
                    errors.push({
                        word: cleanWord,
                        originalWord: word,
                        suggestions: suggestions,
                        node: node
                    });
                    errorCount++;
                }
            }
        }
    }
    
    errors.forEach(error => {
        erroresActuales.set(error.word, error);
    });
    
    updateErrorCountDisplay(errorCount);
    
    if (!isUserTyping) {
        requestAnimationFrame(() => {
            applyVisualMarking();
        });
    }
}

// Obtener todos los nodos de texto del documento
function getTextNodes(element) {
    const textNodes = [];
    const walker = document.createTreeWalker(
        element,
        NodeFilter.SHOW_TEXT,
        {
            acceptNode: function(node) {
                // Ignorar nodos vacíos o con solo espacios
                if (!node.textContent || node.textContent.trim() === '') {
                    return NodeFilter.FILTER_REJECT;
                }
                
                // Ignorar nodos dentro de elementos que no deben ser verificados
                const parent = node.parentElement;
                if (parent && ['SCRIPT', 'STYLE', 'A'].includes(parent.tagName)) {
                    return NodeFilter.FILTER_REJECT;
                }
                
                return NodeFilter.FILTER_ACCEPT;
            }
        }
    );
    
    let node;
    while (node = walker.nextNode()) {
        textNodes.push(node);
    }
    
    return textNodes;
}

// Función para aplicar marcado visual de errores ortográficos usando overlay
function applyVisualMarking() {
    if (erroresActuales.size === 0) {
        clearVisualMarking();
        return;
    }
    
    if (isUserTyping) {
        return;
    }
    
    isApplyingVisualMarking = true;
    
    try {
        createOrUpdateSpellOverlay();
        updateErrorCountDisplay();
    } finally {
        setTimeout(() => {
            isApplyingVisualMarking = false;
        }, 150);
    }
}

// Función para crear o actualizar el overlay de errores ortográficos
function createOrUpdateSpellOverlay() {
    if (isUserTyping) return;
    
    const editorElement = window.editor.sourceElement;
    if (!editorElement) return;
    
    let overlay = document.getElementById('spell-checker-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'spell-checker-overlay';
        overlay.className = 'spell-checker-overlay';
        
        const editorContainer = editorElement.closest('.contText') || editorElement.parentElement;
        if (editorContainer) {
            editorContainer.appendChild(overlay);
        } else {
            document.body.appendChild(overlay);
        }
    }
    
    updateOverlayPosition(overlay, editorElement);
    
    overlay.innerHTML = '';
    
    const MAX_MARKERS = 30;
    let markerCount = 0;
    
    for (const [word, error] of erroresActuales) {
        if (markerCount >= MAX_MARKERS) break;
        createErrorMarker(overlay, word, error, editorElement);
        markerCount++;
    }
}

// Función para actualizar la posición del overlay
function updateOverlayPosition(overlay, editorElement) {
    // Si el overlay está dentro del contenedor del editor, usar posición relativa
    const editorContainer = editorElement.closest('.contText');
    if (overlay.parentElement === editorContainer) {
        overlay.style.position = 'absolute';
        overlay.style.top = '0px';
        overlay.style.left = '0px';
        overlay.style.width = '100%';
        overlay.style.height = '100%';
    } else {
        // Si está en body, usar posición absoluta con coordenadas del viewport
        const rect = editorElement.getBoundingClientRect();
        const scrollY = window.scrollY || document.documentElement.scrollTop;
        const scrollX = window.scrollX || document.documentElement.scrollLeft;
        
        overlay.style.position = 'absolute';
        overlay.style.top = `${rect.top + scrollY}px`;
        overlay.style.left = `${rect.left + scrollX}px`;
        overlay.style.width = `${rect.width}px`;
        overlay.style.height = `${rect.height}px`;
    }
    
    overlay.style.pointerEvents = 'none';
    overlay.style.zIndex = '1';
    overlay.style.overflow = 'visible';
    overlay.style.margin = '0';
    overlay.style.padding = '0';
    overlay.style.border = 'none';
    overlay.style.outline = 'none';
}

// Función para reposicionar marcadores existentes
function repositionExistingMarkers() {
    if (isUserTyping) return;
    
    const overlay = document.getElementById('spell-checker-overlay');
    if (!overlay) return;
    
    const editorElement = window.editor.sourceElement;
    if (!editorElement) return;
    
    updateOverlayPosition(overlay, editorElement);
    
    const markers = overlay.querySelectorAll('.spell-error-mark');
    const MAX_REPOSITION = 20;
    let repositioned = 0;
    
    markers.forEach(marker => {
        if (repositioned >= MAX_REPOSITION) {
            marker.remove();
            return;
        }
        
        const word = marker.getAttribute('data-word');
        const occurrence = parseInt(marker.getAttribute('data-occurrence')) || 0;
        
        try {
            const wordPositions = findWordPositionsInEditor(editorElement, word);
            
            if (wordPositions.length > occurrence) {
                const position = wordPositions[occurrence];
                
                marker.style.left = `${position.relativeX}px`;
                marker.style.top = `${position.relativeY}px`;
                marker.style.width = `${position.width}px`;
                marker.style.height = `${position.height}px`;
                
                marker._wordRange = position.range;
                marker._wordPosition = position;
                repositioned++;
            } else {
                marker.remove();
            }
        } catch (error) {
            marker.remove();
        }
    });
}

// Función para crear un marcador de error individual con posicionamiento preciso
function createErrorMarker(overlay, word, error, editorElement) {
    if (isUserTyping) return;
    
    try {
        const wordPositions = findWordPositionsInEditor(editorElement, word);
        
        if (wordPositions.length === 0) {
            return;
        }
        
        const MAX_OCCURRENCES_PER_WORD = 3;
        const limitedPositions = wordPositions.slice(0, MAX_OCCURRENCES_PER_WORD);
        
        limitedPositions.forEach((position, index) => {
            createPreciseMarker(overlay, word, error, position, index);
        });
        
    } catch (error) {
        console.error(`Error creando marcador para "${word}":`, error);
    }
}

// Función para encontrar todas las posiciones de una palabra en el editor
function findWordPositionsInEditor(editorElement, targetWord) {
    const positions = [];
    const MAX_POSITIONS = 3;
    
    const walker = document.createTreeWalker(
        editorElement,
        NodeFilter.SHOW_TEXT,
        {
            acceptNode: function(node) {
                if (!node.textContent || node.textContent.trim() === '') {
                    return NodeFilter.FILTER_REJECT;
                }
                return NodeFilter.FILTER_ACCEPT;
            }
        }
    );
    
    let node;
    while (node = walker.nextNode()) {
        if (positions.length >= MAX_POSITIONS) break;
        
        const text = node.textContent;
        const regex = new RegExp(`\\b${escapeRegExp(targetWord)}\\b`, 'gi');
        let match;
        
        while ((match = regex.exec(text)) !== null) {
            if (positions.length >= MAX_POSITIONS) break;
            
            try {
                const range = document.createRange();
                range.setStart(node, match.index);
                range.setEnd(node, match.index + targetWord.length);
                
                const rects = range.getClientRects();
                const editorRect = editorElement.getBoundingClientRect();
                
                if (rects.length > 0) {
                    const rect = rects[0];
                    
                    const relativeX = rect.left - editorRect.left;
                    const relativeY = rect.top - editorRect.top;
                    
                    positions.push({
                        node: node,
                        startOffset: match.index,
                        endOffset: match.index + targetWord.length,
                        rect: rect,
                        relativeX: relativeX,
                        relativeY: relativeY,
                        width: rect.width,
                        height: rect.height,
                        range: range
                    });
                }
            } catch (rangeError) {
                
            }
        }
    }
    
    return positions;
}

// Función para escapar caracteres especiales en expresiones regulares
function escapeRegExp(string) {
    return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

// Función para crear un marcador preciso
function createPreciseMarker(overlay, word, error, position, index) {
  try {
      // Crear el marcador
      const marker = document.createElement('span');
      marker.className = 'spell-error-mark';
      marker.setAttribute('data-word', word);
      marker.setAttribute('data-occurrence', index);
      marker.setAttribute('data-suggestions', JSON.stringify(error.suggestions));
      
      // Posicionamiento preciso relativo al editor
      marker.style.position = 'absolute';
      marker.style.left = `${position.relativeX}px`;
      marker.style.top = `${position.relativeY}px`;
      marker.style.width = `${position.width}px`;
      marker.style.height = `${position.height}px`;
      marker.style.zIndex = '1';
      marker.style.pointerEvents = 'none';
      marker.style.cursor = 'default';
      marker.style.borderBottom = '2px wavy #ff0000';
      marker.style.background = 'transparent';
      marker.style.borderRadius = '2px';
      marker.style.overflow = 'hidden';
      
      // Remover texto visible - solo mostrar el marcado visual
      marker.textContent = '';
      marker.style.fontSize = '0';
      marker.style.color = 'transparent';
      marker.style.display = 'block';
      marker.style.alignItems = 'unset';
      marker.style.justifyContent = 'unset';
      
      // Almacenar referencia al range para actualizaciones
      marker._wordRange = position.range;
      marker._wordPosition = position;
      marker._word = word;
      marker._error = error;
      
      // Agregar al overlay
      overlay.appendChild(marker);
      
      console.log(`✅ Marcador preciso creado para "${word}" (${index + 1}) en posición (${position.relativeX}, ${position.relativeY})`);
      
  } catch (error) {
      console.error(`Error creando marcador preciso para "${word}":`, error);
  }
}

// Function to show word suggestions
function showWordSuggestions(word, suggestions, marker){
    const existingMenu = document.getElementById('spell-suggestions-menu');
    if (existingMenu){
        existingMenu.remove();
    }

    const menu = document.createElement('div');
    menu.id = 'spell-suggestions-menu';
    menu.className = 'spell-suggestions-menu';

    const markerRect = marker.getBoundingClientRect();
    const scrollY = window.scrollY || document.documentElement.scrollTop;
    const scrollX = window.scrollX || document.documentElement.scrollLeft;

    menu.style.position = 'absolute';
    menu.style.left = `${markerRect.left + scrollX}px`;
    menu.style.top = `${markerRect.bottom + scrollY + 5}px`;
    menu.style.zIndex = '10050';
    
    // Asegurar que el menú no se salga de la pantalla
    const menuWidth = 200;
    const menuHeight = 200;
    
    if (markerRect.left + menuWidth > window.innerWidth) {
        menu.style.left = `${window.innerWidth - menuWidth - 10}px`;
    }
    
    if (markerRect.bottom + menuHeight > window.innerHeight) {
        menu.style.top = `${markerRect.top + scrollY - menuHeight - 5}px`;
    }

    const limitedSuggestions = suggestions.slice(0, 3);

    limitedSuggestions.forEach(suggestion => {
        const option = document.createElement('div');
        option.className = 'spell-suggestion-option';
        option.textContent = suggestion;
        option.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            replaceWordInEditor(word, suggestion);
            menu.remove();
        });
        menu.appendChild(option);
    });

    const ignoreOption = document.createElement('div');
    ignoreOption.className = 'spell-suggestion-option ignore-option';
    ignoreOption.textContent = 'Ignorar palabra';
    ignoreOption.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        ignoreWord(word);
        menu.remove();
    });
    menu.appendChild(ignoreOption);

    document.body.appendChild(menu);

    // Cerrar menú al hacer clic fuera o click derecho fuera
    const closeMenu = (e) => {
        if (!menu.contains(e.target) && !marker.contains(e.target)) {
            menu.remove();
            document.removeEventListener('click', closeMenu);
            document.removeEventListener('contextmenu', closeMenu);
            document.removeEventListener('scroll', closeMenu);
        }
    };

    // Cerrar al hacer click izquierdo o derecho fuera, o al hacer scroll
    document.addEventListener('click', closeMenu);
    document.addEventListener('contextmenu', closeMenu);
    document.addEventListener('scroll', closeMenu, { once: true });

    // Forzar un reflow para asegurar que se muestre correctamente
    requestAnimationFrame(() => {
        menu.style.visibility = 'visible';
    });

}

function replaceWordInEditor(originalWord, newWord) {
    if (!window.editor) {
        console.error('Editor no disponible');
        return;
    }

    const editor = window.editor;
    const currentContent = editor.getData();

    // Usar regex con límites de palabra para reemplazo preciso
    const wordRegex = new RegExp(`\\b${escapeRegExp(originalWord)}\\b`, 'gi');
    const newContent = currentContent.replace(wordRegex, newWord);

    // Actualizar contenido del editor
    editor.setData(newContent);

    // Remover la palabra de los errores actuales
    erroresActuales.delete(originalWord);

    // Actualizar contador de errores
    updateErrorCountDisplay();

    // Re-verificar ortografía después de un delay para que el DOM se actualice
    setTimeout(() => {
        checkSpelling();
    }, 200);
}

function ignoreWord(word) {
    palabrasIgnoradas.add(word.toLowerCase());
    
    localStorage.setItem('palabrasIgnoradas', JSON.stringify(Array.from(palabrasIgnoradas)));
    erroresActuales.delete(word);
    updateErrorCountDisplay();

    Swal.fire({
        title: 'Palabra ignorada',
        text: `"${word}" será ignorada en futuras revisiones`,
        icon: 'info',
        timer: 1500,
        showConfirmButton: false,
        toast: true,
        position: 'top-right'
    });

    setTimeout(() => {
        checkSpelling();
    }, 100);
}

// Función auxiliar para encontrar el nodo de texto en una posición específica
function findTextNodeAtPosition(element, position) {
    const walker = document.createTreeWalker(
        element,
        NodeFilter.SHOW_TEXT,
        null,
        false
    );
    
    let currentPosition = 0;
    let node;
    
    while (node = walker.nextNode()) {
        const nodeLength = node.textContent.length;
        if (currentPosition + nodeLength >= position) {
            return node;
        }
        currentPosition += nodeLength;
    }
    
    return null;
}

// Mostrar todos los errores en un modal personalizado
function showAllErrors() {
    // Verificar si hay errores ortográficos para mostrar
    if (erroresActuales.size === 0) {
        Swal.fire({
            title: 'Sin errores',
            text: 'No se encontraron errores ortográficos',
            timer: 2000,
            showConfirmButton: false
        });
        return;
    }
    
    // Obtener referencias a los elementos del modal personalizado
    const modal = document.getElementById('spell-checker-modal');
    const title = document.getElementById('spell-modal-title');
    const errorsList = document.getElementById('spell-errors-list');
    
    // Actualizar título
    title.textContent = `Errores ortográficos encontrados (${erroresActuales.size})`;
    
    // Limpiar lista anterior
    errorsList.innerHTML = '';
    
    // Generar lista de errores
    erroresActuales.forEach((error, word) => {
        const errorItem = document.createElement('div');
        errorItem.className = 'spell-error-item';
        errorItem.setAttribute('data-word', word);
        
        const suggestions = error.suggestions.map(suggestion => 
            `<button class="spell-suggestion-btn" data-word="${word}" data-suggestion="${suggestion}">
                ${suggestion}
            </button>`
        ).join('');
        
        errorItem.innerHTML = `
            <div class="spell-error-word">"${word}"</div>
            <div class="spell-error-suggestions">
                <span class="spell-error-suggestions-label">Sugerencias:</span>
                <div class="spell-suggestion-buttons">
                    ${suggestions}
                </div>
            </div>
            <div style="text-align: right;">
                <button class="spell-ignore-btn" data-word="${word}">
                    Ignorar
                </button>
            </div>
        `;
        
        errorsList.appendChild(errorItem);
    });
    
    // Mostrar el modal con animación suave
    modal.style.display = 'flex';
    setTimeout(() => {
        modal.classList.add('show');
    }, 10);
    
    // Adjuntar eventos de interacción al modal
    attachCustomModalEvents();
}

// Función para adjuntar eventos del modal personalizado
function attachCustomModalEvents() {
    // Adjuntar eventos a los botones de sugerencias (evitando duplicados)
    const suggestionBtns = document.querySelectorAll('.spell-suggestion-btn:not([data-events-attached])');
    
    suggestionBtns.forEach(btn => {
        btn.setAttribute('data-events-attached', 'true');
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const word = e.target.getAttribute('data-word');
            const suggestion = e.target.getAttribute('data-suggestion');
            applyCorrection(word, suggestion);
        });
    });
    
    // Adjuntar eventos a los botones de ignorar (evitando duplicados)
    const ignoreBtns = document.querySelectorAll('.spell-ignore-btn:not([data-events-attached])');
    
    ignoreBtns.forEach(btn => {
        btn.setAttribute('data-events-attached', 'true');
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const word = e.target.getAttribute('data-word');
            ignoreWordFromModal(word);
        });
    });
    
    // Adjuntar eventos al botón "Aplicar todas las correcciones"
    const applyAllBtn = document.getElementById('spell-apply-all');
    if (applyAllBtn && !applyAllBtn.hasAttribute('data-events-attached')) {
        applyAllBtn.setAttribute('data-events-attached', 'true');
        applyAllBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            applyAllCorrections();
        });
    }
    
    // Adjuntar eventos al botón "Ignorar todos"
    const ignoreAllBtn = document.getElementById('spell-ignore-all');
    if (ignoreAllBtn && !ignoreAllBtn.hasAttribute('data-events-attached')) {
        ignoreAllBtn.setAttribute('data-events-attached', 'true');
        ignoreAllBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            ignoreAllWords();
        });
    }
    
    // Adjuntar eventos a los botones de cerrar modal
    const closeBtn = document.getElementById('spell-modal-close-btn');
    const closeXBtn = document.getElementById('spell-modal-close');
    
    if (closeBtn && !closeBtn.hasAttribute('data-events-attached')) {
        closeBtn.setAttribute('data-events-attached', 'true');
        closeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            closeSpellModal();
        });
    }
    
    if (closeXBtn && !closeXBtn.hasAttribute('data-events-attached')) {
        closeXBtn.setAttribute('data-events-attached', 'true');
        closeXBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            closeSpellModal();
        });
    }
    
    // Permitir cerrar el modal haciendo clic fuera de él
    const modal = document.getElementById('spell-checker-modal');
    if (modal && !modal.hasAttribute('data-events-attached')) {
        modal.setAttribute('data-events-attached', 'true');
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeSpellModal();
            }
        });
    }
}

// Función para actualizar el contenido del modal sin cerrarlo
function updateModalContent() {
    // Actualizar dinámicamente el contenido del modal sin cerrarlo
    const title = document.getElementById('spell-modal-title');
    const errorsList = document.getElementById('spell-errors-list');
    
    if (!title || !errorsList) {
        return;
    }
    
    // Actualizar título
    title.textContent = `Errores ortográficos encontrados (${erroresActuales.size})`;
    
    // Limpiar lista anterior
    errorsList.innerHTML = '';
    
    // Generar lista de errores actualizada
    erroresActuales.forEach((error, word) => {
        const errorItem = document.createElement('div');
        errorItem.className = 'spell-error-item';
        errorItem.setAttribute('data-word', word);
        
        const suggestions = error.suggestions.map(suggestion => 
            `<button class="spell-suggestion-btn" data-word="${word}" data-suggestion="${suggestion}">
                ${suggestion}
            </button>`
        ).join('');
        
        errorItem.innerHTML = `
            <div class="spell-error-word">"${word}"</div>
            <div class="spell-error-suggestions">
                <span class="spell-error-suggestions-label">Sugerencias:</span>
                <div class="spell-suggestion-buttons">
                    ${suggestions}
                </div>
            </div>
            <div style="text-align: right;">
                <button class="spell-ignore-btn" data-word="${word}">
                    Ignorar
                </button>
            </div>
        `;
        
        errorsList.appendChild(errorItem);
    });
    
    // Limpiar atributos de eventos para permitir re-adjuntar
    const allButtons = document.querySelectorAll('.spell-suggestion-btn, .spell-ignore-btn');
    allButtons.forEach(btn => {
        btn.removeAttribute('data-events-attached');
    });
    
    // Re-adjuntar eventos a los nuevos elementos
    attachCustomModalEvents();
}

// Función para cerrar el modal personalizado
function closeSpellModal() {
    const modal = document.getElementById('spell-checker-modal');
    if (modal) {
        modal.classList.remove('show');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    }
}

// Función para aplicar una corrección desde el modal
function applyCorrection(originalWord, newWord) {
    // Aplicar una corrección ortográfica específica en el editor
    if (!window.editor) {
        return;
    }
    
    const editor = window.editor;
    const currentContent = editor.getData();
    
    // Reemplazar la palabra en el contenido
    const wordRegex = new RegExp(`\\b${originalWord.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}\\b`, 'gi');
    const newContent = currentContent.replace(wordRegex, newWord);
    
    // Actualizar el contenido del editor con la corrección
    editor.setData(newContent);
    
    // Remover la palabra de los errores actuales
    erroresActuales.delete(originalWord);
    
    // Actualizar el contador de errores
    updateErrorCountDisplay();
    
    // Mostrar notificación
    Swal.fire({
        title: 'Corrección aplicada',
        text: `"${originalWord}" → "${newWord}"`,
        icon: 'success',
        timer: 1500,
        showConfirmButton: false,
        toast: true,
        position: 'top-right'
    });
    
    // Actualizar el modal sin cerrarlo
    setTimeout(() => {
        if (erroresActuales.size > 0) {
            // Actualizar el modal con los errores restantes
            updateModalContent();
        } else {
            // Si no hay más errores, cerrar el modal
            closeSpellModal();
            Swal.fire({
                title: '¡Perfecto!',
                text: 'No hay más errores ortográficos',
                icon: 'success',
                timer: 50000,
                showConfirmButton: false
            });
        }
    }, 500);
}

// Función para ignorar una palabra específica desde el modal
function ignoreWordFromModal(word) {
    // Agregar a la lista de palabras ignoradas
    palabrasIgnoradas.add(word.toLowerCase());
    
    // Guardar en localStorage
    localStorage.setItem('palabrasIgnoradas', JSON.stringify(Array.from(palabrasIgnoradas)));
    
    // Remover de los errores actuales
    erroresActuales.delete(word);
    
    // Actualizar el contador de errores
    updateErrorCountDisplay();
    
    // Mostrar notificación
    Swal.fire({
        title: 'Palabra ignorada',
        text: `"${word}" será ignorada en futuras revisiones`,
        icon: 'info',
        timer: 1500,
        showConfirmButton: false
    });
    
    // Actualizar el modal sin cerrarlo
    setTimeout(() => {
        if (erroresActuales.size > 0) {
            // Actualizar el modal con los errores restantes
            updateModalContent();
        } else {
            // Si no hay más errores, cerrar el modal
            closeSpellModal();
            Swal.fire({
                title: '¡Perfecto!',
                text: 'No hay más errores ortográficos',
                icon: 'success',
                timer: 50000,
                showConfirmButton: false
            });
        }
    }, 500);
}

// Función para aplicar todas las correcciones
function applyAllCorrections() {
    if (erroresActuales.size === 0) {
        Swal.fire({
            title: 'Sin errores',
            text: 'No hay errores para corregir',
            icon: 'info',
            timer: 2000,
            showConfirmButton: false
        });
        return;
    }
    
    // Remover aria-hidden temporalmente del main para evitar conflictos
    const mainElement = document.getElementById('app-crear-articulo');
    const originalAriaHidden = mainElement ? mainElement.getAttribute('aria-hidden') : null;
    if (mainElement) {
        mainElement.removeAttribute('aria-hidden');
    }
    
    // Ocultar modal personalizado durante la confirmación
    const spellModal = document.getElementById('spell-checker-modal');
    if (spellModal) {
        spellModal.classList.add('confirmation-mode');
        
        // Timeout de seguridad para restaurar el modal si algo falla
        setTimeout(() => {
            spellModal.classList.remove('confirmation-mode');
        }, 10000); // 10 segundos de timeout
    }
    
    Swal.fire({
        title: '¿Aplicar todas las correcciones?',
        text: `Esta acción aplicará la primera sugerencia de cada palabra (${erroresActuales.size} correcciones)`,
        showCancelButton: true,
        confirmButtonText: 'Sí, aplicar todas',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#F1928D',
        allowOutsideClick: false,
        allowEscapeKey: false,
        focusConfirm: false
    }).then((result) => {
        // Restaurar aria-hidden si existía
        if (mainElement && originalAriaHidden !== null) {
            mainElement.setAttribute('aria-hidden', originalAriaHidden);
        }
        
        // Restaurar modal personalizado
        const spellModal = document.getElementById('spell-checker-modal');
        if (spellModal) {
            spellModal.classList.remove('confirmation-mode');
        }
        
        if (result.isConfirmed) {
            let correctionsApplied = 0;
            const corrections = [];
            
            // Aplicar la primera sugerencia de cada palabra
            erroresActuales.forEach((error, word) => {
                if (error.suggestions && error.suggestions.length > 0) {
                    const suggestion = error.suggestions[0];
                    corrections.push({ original: word, corrected: suggestion });
                    correctionsApplied++;
                }
            });
            
            if (correctionsApplied > 0) {
                // Aplicar todas las correcciones al editor
                const editor = window.editor;
                const currentContent = editor.getData();
                let newContent = currentContent;
                
                corrections.forEach(correction => {
                    const wordRegex = new RegExp(`\\b${correction.original.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}\\b`, 'gi');
                    newContent = newContent.replace(wordRegex, correction.corrected);
                });
                
                // Actualizar el editor
                editor.setData(newContent);
                
                // Limpiar errores actuales
                erroresActuales.clear();
                
                // Actualizar el contador de errores
                updateErrorCountDisplay();
                
                // Cerrar el modal primero
                closeSpellModal();
                
                // Mostrar notificación después de cerrar el modal
                setTimeout(() => {
                    Swal.fire({
                        title: 'Correcciones aplicadas',
                        text: `Se aplicaron ${correctionsApplied} correcciones`,
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-right'
                    });
                }, 100);
            } else {
                Swal.fire({
                    title: 'Sin sugerencias',
                    text: 'No hay sugerencias disponibles para aplicar',
                    icon: 'warning',
                    timer: 2000,
                    showConfirmButton: false
                });
          }
        }
      });
}

// Función para ignorar todas las palabras
function ignoreAllWords() {
    // Remover aria-hidden temporalmente del main para evitar conflictos
    const mainElement = document.getElementById('app-crear-articulo');
    const originalAriaHidden = mainElement ? mainElement.getAttribute('aria-hidden') : null;
    if (mainElement) {
        mainElement.removeAttribute('aria-hidden');
    }
    
    // Ocultar modal personalizado durante la confirmación
    const spellModal = document.getElementById('spell-checker-modal');
    if (spellModal) {
        spellModal.classList.add('confirmation-mode');
        
        // Timeout de seguridad para restaurar el modal si algo falla
        setTimeout(() => {
            spellModal.classList.remove('confirmation-mode');
        }, 10000); // 10 segundos de timeout
    }
    
    Swal.fire({
        title: '¿Ignorar todos los errores?',
        text: 'Esta acción agregará todas las palabras a la lista de ignoradas',
        showCancelButton: true,
        confirmButtonText: 'Sí, ignorar todos',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#F1928D',
        allowOutsideClick: false,
        allowEscapeKey: false,
        focusConfirm: false
    }).then((result) => {
        // Restaurar aria-hidden si existía
        if (mainElement && originalAriaHidden !== null) {
            mainElement.setAttribute('aria-hidden', originalAriaHidden);
        }
        
        // Restaurar modal personalizado
        const spellModal = document.getElementById('spell-checker-modal');
        if (spellModal) {
            spellModal.classList.remove('confirmation-mode');
        }
        
        if (result.isConfirmed) {
            // Agregar todas las palabras a la lista de ignoradas
            erroresActuales.forEach((error, word) => {
                palabrasIgnoradas.add(word.toLowerCase());
            });
            
            // Guardar en localStorage
            localStorage.setItem('palabrasIgnoradas', JSON.stringify(Array.from(palabrasIgnoradas)));
            
            // Limpiar errores actuales
            erroresActuales.clear();
            
            // Actualizar el contador de errores
            updateErrorCountDisplay();
            
            // Cerrar el modal primero
            closeSpellModal();
            
            // Mostrar notificación después de cerrar el modal
            setTimeout(() => {
                Swal.fire({
                    title: 'Todas las palabras ignoradas',
                    text: 'Se han agregado todas las palabras a la lista de ignoradas',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-right'
                });
            }, 100);
        }
    });
}


// Limpiar todos los errores y ocultar el contador
function clearAllErrors() {
    erroresActuales.clear();
    clearVisualMarking();
    updateErrorCountDisplay(0);
}

// Función para limpiar el marcado visual de errores
function clearVisualMarking() {
    // Remover el overlay de errores ortográficos
    const overlay = document.getElementById('spell-checker-overlay');
    if (overlay) {
        overlay.remove();
    }
    
    console.log('🧹 Marcado visual limpiado');
}

// Actualizar contador de errores
function updateErrorCountDisplay(count) {
    // DESACTIVADO TEMPORALMENTE - Contador de errores deshabilitado
    // Ocultar contador si ya existe en el DOM
    const existingCounter = document.getElementById('spell-error-counter');
    if (existingCounter) {
        existingCounter.style.display = 'none';
    }
    return;
    
    // Si no se pasa count, usar el tamaño actual de erroresActuales
    const errorCount = count !== undefined ? count : erroresActuales.size;
    
    let counter = document.getElementById('spell-error-counter');
    
    if (errorCount > 0) {
        if (!counter) {
            counter = document.createElement('div');
            counter.id = 'spell-error-counter';
            counter.className = 'spell-error-count';
            document.body.appendChild(counter);
        }
        counter.textContent = `${errorCount} error${errorCount !== 1 ? 'es' : ''}`;
        counter.style.display = 'block';
    } else if (counter) {
        counter.style.display = 'none';
    }
}


// Función para limpiar texto
function cleanText(text) {
    return text.replace(/^[.,\/#!$%\^&\*;:{}=\-_`~()""""¿?''¡!+0-9\u201C\u201D\u2018\u2019\u00AB\u00BB\u2039\u203A]+|[.,\/#!$%\^&\*;:{}=\-_`~()""""¿?''¡!+0-9\u201C\u201D\u2018\u2019\u00AB\u00BB\u2039\u203A]+$/g, '');
}

// Función para calcular similitud entre palabras (Levenshtein distance)
function levenshteinDistance(str1, str2) {
    const matrix = [];
    const len1 = str1.length;
    const len2 = str2.length;
    
    for (let i = 0; i <= len2; i++) {
        matrix[i] = [i];
    }
    
    for (let j = 0; j <= len1; j++) {
        matrix[0][j] = j;
    }
    
    for (let i = 1; i <= len2; i++) {
        for (let j = 1; j <= len1; j++) {
            if (str2.charAt(i - 1) === str1.charAt(j - 1)) {
                matrix[i][j] = matrix[i - 1][j - 1];
            } else {
                matrix[i][j] = Math.min(
                    matrix[i - 1][j - 1] + 1,
                    matrix[i][j - 1] + 1,
                    matrix[i - 1][j] + 1
                );
            }
        }
    }
    
    return matrix[len2][len1];
}

// Función para mejorar sugerencias - SIMPLIFICADA
function improveSuggestions(originalWord, suggestions) {
    // 1. Primero, verificar si tenemos una corrección específica conocida
    const specificCorrection = getSpecificCorrection(originalWord);
    if (specificCorrection) {
        return [specificCorrection];
    }
    
    // 2. Si no hay sugerencias del diccionario, generar variaciones básicas
    if (!suggestions || suggestions.length === 0) {
        return generateBasicVariations(originalWord).slice(0, 3);
    }
    
    // 3. Filtrar sugerencias del diccionario por similitud
    const filteredSuggestions = suggestions
        .map(suggestion => ({
            word: suggestion,
            similarity: calculateSimilarity(originalWord, suggestion)
        }))
        .filter(item => item.similarity > 0.5) // Solo sugerencias con al menos 50% de similitud
        .sort((a, b) => b.similarity - a.similarity)
        .slice(0, 3)
        .map(item => item.word);
    
    // 4. Si no hay sugerencias buenas del diccionario, usar variaciones básicas
    if (filteredSuggestions.length === 0) {
        return generateBasicVariations(originalWord).slice(0, 3);
    }
    
    return filteredSuggestions;
}

// Obtener corrección específica para palabras conocidas
function getSpecificCorrection(word) {
    const corrections = {
        'planeacion': 'planeación',
        'administracion': 'administración',
        'capacitacion': 'capacitación',
        'organizacion': 'organización',
        'comunicacion': 'comunicación',
        'educacion': 'educación',
        'investigacion': 'investigación',
        'operacion': 'operación',
        'produccion': 'producción',
        'distribucion': 'distribución',
        'implementacion': 'implementación',
        'evaluacion': 'evaluación',
        'planificacion': 'planificación',
        'certificacion': 'certificación',
        'especializacion': 'especialización',
        'presentacion': 'presentación',
        'presentasion': 'presentación',
        'administrasion': 'administración',
        'capacitasion': 'capacitación',
        'organizasion': 'organización',
        'comunicasion': 'comunicación',
        'educasion': 'educación',
        'investigasion': 'investigación',
        'operasion': 'operación',
        'produccion': 'producción',
        'distribusion': 'distribución',
        'implementasion': 'implementación',
        'evaluasion': 'evaluación',
        'planificasion': 'planificación',
        'certificasion': 'certificación',
        'especializasion': 'especialización',
        'leccion': 'lección',
        'deberia': 'debería',
        'tendria': 'tendría',
        'podria': 'podría',
        'habria': 'habría',
        'estaria': 'estaría',
        'seria': 'sería',
        'asi': 'así',
        'tambien': 'también',
        'solo': 'sólo',
        'aun': 'aún',
        'mas': 'más',
        'porque': 'por qué',
        'si': 'sí',
        'el': 'él',
        'te': 'té',
        'mi': 'mí',
        'se': 'sé',
        'tu': 'tú',
        'su': 'sú'
    };
    
    return corrections[word.toLowerCase()] || null;
}

// Generar variaciones básicas solo para casos específicos
function generateBasicVariations(word) {
    const variations = [];
    const lowerWord = word.toLowerCase();
    
    // Solo para palabras terminadas en -cion, -sion, -cion
    if (lowerWord.endsWith('cion')) {
        variations.push(lowerWord.slice(0, -4) + 'ción');
    }
    
    if (lowerWord.endsWith('sion')) {
        // CORRECCIÓN: "sion" debe cambiarse a "ción", no a "sión"
        variations.push(lowerWord.slice(0, -4) + 'ción');
    }
    
    return variations;
}

// Función mejorada para calcular similitud
function calculateSimilarity(str1, str2) {
    const s1 = str1.toLowerCase();
    const s2 = str2.toLowerCase();
    
    // Si son exactamente iguales (ignorando acentos)
    if (removeAccents(s1) === removeAccents(s2)) {
        return 1.0;
    }
    
    // Calcular similitud usando Levenshtein distance
    const distance = levenshteinDistance(s1, s2);
    const maxLength = Math.max(s1.length, s2.length);
    const similarity = 1 - (distance / maxLength);
    
    // Bonus por coincidencias al inicio
    let prefixBonus = 0;
    for (let i = 0; i < Math.min(s1.length, s2.length); i++) {
        if (s1[i] === s2[i]) {
            prefixBonus += 0.1;
        } else {
            break;
        }
    }
    
    return Math.min(1.0, similarity + prefixBonus);
}

// Función para remover acentos
function removeAccents(str) {
    return str.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
}

// Función para detectar si la diferencia es solo de acentos
function hasAccentDifference(str1, str2) {
    return removeAccents(str1.toLowerCase()) === removeAccents(str2.toLowerCase());
}

// Funciones eliminadas - algoritmo simplificado

// Función para obtener sugerencias mejoradas
function getImprovedSuggestions(word) {
    if (!spell) return [];
    
    const originalSuggestions = spell.suggest(word);
    return improveSuggestions(word, originalSuggestions);
}

// Función para revisar todo el texto (botón manual)
function reviewAllText() {
    if (!window.editor || !isSpellCheckerReady) {
        Swal.fire({
            title: 'Corrector no disponible',
            text: 'El corrector ortográfico aún se está cargando. Intenta en unos segundos.',
            icon: 'info',
            timer: 3000,
            showConfirmButton: false
        });
        return;
    }
    
    const htmlContent = window.editor.getData();
    if (!htmlContent || htmlContent.trim() === '') {
        Swal.fire({
            title: 'Sin contenido',
            text: 'No hay texto para revisar',
            icon: 'info',
            timer: 2000,
            showConfirmButton: false
        });
    return; 
  }
    
    // Ejecutar verificación
    checkSpelling();
    
    const errorCount = erroresActuales.size;
    console.log('reviewAllText() - errorCount:', errorCount);
    if (errorCount > 0) {
        // Usar el modal personalizado en lugar de SweetAlert2
        console.log('Llamando a showAllErrors() desde reviewAllText()');
        showAllErrors();
    } else {
        Swal.fire({
            title: '¡Perfecto!',
            text: 'No se encontraron errores ortográficos',
            timer: 2000,
            showConfirmButton: false
        });
    }
}


// Función para debug del z-index
function debugZIndexHierarchy() {
    console.log('🎯 DEBUG - Jerarquía de Z-Index:');
    
    const elementsToCheck = [
        '.menu-lateral',
        '.spell-checker-overlay', 
        '.spell-error-mark',
        '.spell-suggestions-menu',
        '.view-programar',
        '.editor-buttons',
        '.spell-modal',
        '#editor',
        '.contText',
        '.container__crear__articulo'
    ];
    
    elementsToCheck.forEach(selector => {
        const element = document.querySelector(selector);
        if (element) {
            const style = window.getComputedStyle(element);
            console.log(`${selector}: z-index = ${style.zIndex}, position = ${style.position}`);
        }
    });
}

// Exportar funciones para uso global
window.spellChecker = {
    initialize: initializeSpellChecker,
    reviewAll: reviewAllText,
    checkSpelling: checkSpelling,
    debugZIndex: debugZIndexHierarchy
};

// Inicializar cuando el DOM esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeSpellChecker);
} else {
    initializeSpellChecker();
}

