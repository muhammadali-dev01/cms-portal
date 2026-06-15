<script>
function menuBuilder(pages, initialItems, initialKind, initialScope, initialPageId, initialDefault) {
    return {
        pages: pages || [],
        items: Array.isArray(initialItems) ? initialItems : [],
        activeItem: null,
        draggingWidget: null,
        kind: initialKind || 'navigation',
        scope: initialScope || 'static',
        pageId: initialPageId || '',
        isDefault: Boolean(initialDefault),
        widgetLibrary: [
            {
                type: 'link',
                label: 'Custom Link',
                badge: 'URL',
                icon: 'fa-link',
                description: 'Add a standard menu item that points to any URL.',
            },
            {
                type: 'page',
                label: 'Page Link',
                badge: 'PAGE',
                icon: 'fa-file-lines',
                description: 'Link directly to one of your published pages.',
            },
            {
                type: 'group',
                label: 'Dropdown',
                badge: 'MENU',
                icon: 'fa-folder-tree',
                description: 'Create a parent item and place submenu items underneath it.',
            },
        ],

        init() {
            this.items = this.normalizeItems(this.items);

            if (this.scope === 'static') {
                this.pageId = '';
            }

            if (!this.activeItem && this.items.length) {
                this.activeItem = this.items[0];
            }
        },

        normalizeItems(items) {
            return (items || []).map((item) => ({
                id: item.id ?? this.makeId(item.widget_type || 'item'),
                widget_type: item.widget_type || 'link',
                label: item.label || 'Menu Item',
                url: item.url || '',
                page_id: item.page_id || '',
                children: this.normalizeItems(item.children || []),
            }));
        },

        makeId(prefix = 'item') {
            return `${prefix}-${Date.now()}-${Math.random().toString(36).slice(2, 8)}`;
        },

        createWidget(type) {
            const base = {
                id: this.makeId(type),
                widget_type: type,
                label: 'Menu Item',
                url: '',
                page_id: '',
                children: [],
            };

            if (type === 'link') {
                base.label = 'New Link';
                base.url = '#';
            } else if (type === 'page') {
                base.label = 'Page Link';
            } else if (type === 'group') {
                base.label = 'Dropdown';
            }

            return base;
        },

        startWidgetDrag(type) {
            this.draggingWidget = type;
        },

        dropWidget(parent) {
            if (!this.draggingWidget) {
                return;
            }

            this.addWidget(this.draggingWidget, parent);
            this.draggingWidget = null;
        },

        addWidget(type, parent = null) {
            const widget = this.createWidget(type);

            if (parent) {
                parent.children = Array.isArray(parent.children) ? parent.children : [];
                parent.children.push(widget);
            } else {
                this.items.push(widget);
            }

            this.activeItem = widget;
        },

        addChildToActive() {
            if (!this.activeItem) {
                this.addWidget('link');
                return;
            }
            this.addWidget('link', this.activeItem);
        },

        duplicateActive() {
            if (!this.activeItem) {
                return;
            }

            const clone = this.deepClone(this.activeItem);
            clone.id = this.makeId(clone.widget_type || 'item');
            clone.label = `${clone.label} copy`;

            const parent = this.findParent(this.items, this.activeItem.id);

            if (parent) {
                const index = parent.children.findIndex((item) => item.id === this.activeItem.id);
                parent.children.splice(index + 1, 0, clone);
            } else {
                const index = this.items.findIndex((item) => item.id === this.activeItem.id);
                this.items.splice(index + 1, 0, clone);
            }

            this.activeItem = clone;
        },

        removeActive() {
            if (!this.activeItem) {
                return;
            }

            const removed = this.removeById(this.items, this.activeItem.id);

            if (removed) {
                this.activeItem = null;
            }
        },

        removeItem(list, index) {
            const [removed] = list.splice(index, 1);

            if (removed && this.activeItem && removed.id === this.activeItem.id) {
                this.activeItem = null;
            }
        },

        removeChild(parent, index) {
            if (!parent || !Array.isArray(parent.children)) {
                return;
            }

            const [removed] = parent.children.splice(index, 1);

            if (removed && this.activeItem && removed.id === this.activeItem.id) {
                this.activeItem = null;
            }
        },

        moveUp(list, index) {
            if (index <= 0) {
                return;
            }

            [list[index - 1], list[index]] = [list[index], list[index - 1]];
        },

        moveDown(list, index) {
            if (index >= list.length - 1) {
                return;
            }

            [list[index + 1], list[index]] = [list[index], list[index + 1]];
        },

        selectItem(item) {
            this.activeItem = item;
        },

        syncPageLink(item) {
            if (!item || item.widget_type !== 'page') {
                return;
            }

            const page = this.pages.find((entry) => String(entry.id) === String(item.page_id));

            if (!page) {
                item.url = '';
                return;
            }

            item.label = page.title;
            item.url = `/pages/${page.slug}`;
        },

        handleWidgetTypeChange(item) {
            if (!item) {
                return;
            }

            if (item.widget_type === 'group') {
                item.url = '';
                item.page_id = '';
                return;
            }

            if (item.widget_type === 'link' && !item.url) {
                item.url = '#';
            }

            if (item.widget_type === 'page' && item.page_id) {
                this.syncPageLink(item);
            }
        },

        pageLabel(pageId) {
            const page = this.pages.find((entry) => String(entry.id) === String(pageId));
            return page ? page.title : 'Page';
        },

        deepClone(value) {
            return JSON.parse(JSON.stringify(value));
        },

        findParent(list, itemId) {
            for (const item of list) {
                if (Array.isArray(item.children) && item.children.some((child) => child.id === itemId)) {
                    return item;
                }

                const nested = this.findParent(item.children || [], itemId);
                if (nested) {
                    return nested;
                }
            }

            return null;
        },

        removeById(list, itemId) {
            const index = list.findIndex((item) => item.id === itemId);

            if (index !== -1) {
                list.splice(index, 1);
                return true;
            }

            for (const item of list) {
                if (item.children && this.removeById(item.children, itemId)) {
                    return true;
                }
            }

            return false;
        },

        get itemsJson() {
            return JSON.stringify(this.items);
        },
    };
}
</script>
