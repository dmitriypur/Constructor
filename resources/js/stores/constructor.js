import { defineStore } from 'pinia';

const requiredChoices = {
    1: 'assignment',
    2: 'out-coating',
    3: 'out-color',
    6: 'in-coating',
    7: 'in-color',
};

const quoteFields = {
    assignment: 'type_id',
    'out-coating': 'out_coating_id',
    'out-color': 'out_color_id',
    'out-decor': 'out_decor_id',
    threshold: 'threshold_id',
    'in-coating': 'in_coating_id',
    'in-color': 'in_color_id',
    'in-decor': 'in_decor_id',
    closed: 'closed_id',
    doorknob: 'doorknob_id',
};

export const useConstructorStore = defineStore('door-constructor', {
    state: () => ({
        activeStep: 1,
        selections: {},
        lockCount: 1,
    }),
    getters: {
        layers: state => Object.values(state.selections).sort((a, b) => a.step - b.step),
        sum() {
            return this.layers.reduce((sum, item) => sum + item.price, 0);
        },
        quoteSelection() {
            const selection = { lock_count: this.lockCount, decor_options: [], fitting_options: [] };
            for (const item of this.layers) {
                if (item.optionIndex !== undefined) {
                    const option = { id: item.id, index: Number(item.optionIndex) };
                    if (item.customValue !== undefined) option.value = item.customValue;
                    selection[item.step === 4 ? 'decor_options' : 'fitting_options'].push(option);
                } else {
                    selection[quoteFields[item.type]] = item.id;
                }
            }
            return selection;
        },
        assignmentId: state => state.selections.assignment?.id,
        hasElectronicLock: state => Boolean(Number(state.selections.closed?.electro)),
        canAdvance(state) {
            const required = requiredChoices[state.activeStep];
            if (state.activeStep === 3 && !state.selections['out-coating']?.colorCategories.length) return true;
            if (state.activeStep === 7 && !state.selections['in-coating']?.colorCategories.length) return true;
            return !required || Boolean(state.selections[required]);
        },
    },
    actions: {
        select(type, item) {
            this.selections[type] = {
                ...item,
                type,
                step: this.activeStep,
                price: Number(item.price || 0),
            };
        },
        selectAssignment(item) {
            if (this.assignmentId === item.id) return;

            this.selections = {};
            this.lockCount = 1;
            this.select('assignment', { ...item, category: 'Назначение двери' });
        },
        selectCoating(item) {
            if (this.selections[item.name]?.id === item.id) return;

            const outer = item.side === 'outer';
            delete this.selections[outer ? 'out-color' : 'in-color'];
            if (outer) delete this.selections['out-decor'];

            this.select(item.name, {
                ...item,
                category: outer ? 'Покрытие внешней панели' : 'Покрытие внутренней панели',
                colorCategories: item.colorCat ?? item.color_cat ?? [],
                decorCategories: item.decorCat ?? item.decor_cat ?? [],
            });
        },
        selectFitting(item) {
            if (item.name === 'closed' && Number(item.electro)) delete this.selections.doorknob;
            const photo = Array.isArray(item.photo) ? item.photo : [item.photo, null];
            this.select(item.name, { ...item, photo });
        },
        setLockCount(count) {
            if (this.lockCount === count) return;

            this.lockCount = count;
            delete this.selections.closed;
        },
        next() {
            if (this.activeStep < 10 && this.canAdvance) this.activeStep++;
        },
        previous() {
            if (this.activeStep > 1) this.activeStep--;
        },
    },
});
