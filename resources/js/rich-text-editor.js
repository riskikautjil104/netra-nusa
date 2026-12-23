import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Link from '@tiptap/extension-link';
import Placeholder from '@tiptap/extension-placeholder';

function initRichTextEditors() {
    document.querySelectorAll('[data-rte-root]').forEach((root) => {
        if (root.dataset.rteInitialized === 'true') {
            return;
        }
        root.dataset.rteInitialized = 'true';

        const textarea = root.querySelector('[data-rte-input]');
        const mount = root.querySelector('[data-rte-mount]');
        const toolbar = root.querySelector('[data-rte-toolbar]');

        if (!textarea || !mount || !toolbar) {
            return;
        }

        const initialContent = textarea.value || '';

        const editor = new Editor({
            element: mount,
            extensions: [
                StarterKit.configure({
                    heading: { levels: [2, 3] },
                }),
                Link.configure({
                    openOnClick: false,
                    HTMLAttributes: {
                        rel: 'noopener noreferrer',
                        target: '_blank',
                    },
                }),
                Placeholder.configure({
                    placeholder: 'Tulis isi konten di sini... (mendukung pintasan Markdown seperti ##, -, >)',
                }),
            ],
            content: initialContent,
            editorProps: {
                attributes: {
                    class: 'rte-content min-h-[280px] max-h-[560px] overflow-y-auto px-4 py-3 text-base leading-[1.65] text-ink focus:outline-none',
                },
            },
            onUpdate: ({ editor: instance }) => {
                textarea.value = instance.isEmpty ? '' : instance.getHTML();
                updateToolbarStates(instance, toolbar);
            },
            onSelectionUpdate: ({ editor: instance }) => {
                updateToolbarStates(instance, toolbar);
            },
        });

        const form = root.closest('form');
        if (form) {
            form.addEventListener('submit', () => {
                textarea.value = editor.isEmpty ? '' : editor.getHTML();
            });
        }

        toolbar.addEventListener('click', (event) => {
            const button = event.target.closest('[data-rte-action]');
            if (!button) {
                return;
            }

            event.preventDefault();
            const action = button.dataset.rteAction;
            const chain = editor.chain().focus();

            switch (action) {
                case 'bold':
                    chain.toggleBold().run();
                    break;
                case 'italic':
                    chain.toggleItalic().run();
                    break;
                case 'strike':
                    chain.toggleStrike().run();
                    break;
                case 'h2':
                    chain.toggleHeading({ level: 2 }).run();
                    break;
                case 'h3':
                    chain.toggleHeading({ level: 3 }).run();
                    break;
                case 'paragraph':
                    chain.setParagraph().run();
                    break;
                case 'bulletList':
                    chain.toggleBulletList().run();
                    break;
                case 'orderedList':
                    chain.toggleOrderedList().run();
                    break;
                case 'blockquote':
                    chain.toggleBlockquote().run();
                    break;
                case 'hr':
                    chain.setHorizontalRule().run();
                    break;
                case 'undo':
                    chain.undo().run();
                    break;
                case 'redo':
                    chain.redo().run();
                    break;
                case 'link': {
                    const previousUrl = editor.getAttributes('link').href || 'https://';
                    const url = window.prompt('Masukkan URL tautan (https://... atau /...):', previousUrl);
                    if (url === null) {
                        return;
                    }
                    const trimmed = url.trim();
                    if (trimmed === '') {
                        chain.unsetLink().run();
                        return;
                    }
                    if (!/^(https?:\/\/|mailto:|\/)/i.test(trimmed)) {
                        window.alert('URL tidak valid. Gunakan https://, http://, mailto:, atau jalur internal /.');
                        return;
                    }
                    chain.extendMarkRange('link').setLink({ href: trimmed }).run();
                    break;
                }
                case 'unlink':
                    chain.unsetLink().run();
                    break;
            }

            updateToolbarStates(editor, toolbar);
        });

        updateToolbarStates(editor, toolbar);
    });
}

function updateToolbarStates(editor, toolbar) {
    const activeMap = {
        bold: editor.isActive('bold'),
        italic: editor.isActive('italic'),
        strike: editor.isActive('strike'),
        h2: editor.isActive('heading', { level: 2 }),
        h3: editor.isActive('heading', { level: 3 }),
        paragraph: editor.isActive('paragraph'),
        bulletList: editor.isActive('bulletList'),
        orderedList: editor.isActive('orderedList'),
        blockquote: editor.isActive('blockquote'),
        link: editor.isActive('link'),
    };

    toolbar.querySelectorAll('[data-rte-action]').forEach((btn) => {
        const action = btn.dataset.rteAction;
        const isActive = Boolean(activeMap[action]);
        btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        btn.classList.toggle('bg-navy', isActive);
        btn.classList.toggle('text-white', isActive);
        btn.classList.toggle('text-navy', !isActive);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRichTextEditors);
} else {
    initRichTextEditors();
}
