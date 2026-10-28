import { readFileSync } from 'node:fs';
import vm from 'node:vm';
import assert from 'node:assert/strict';
import test from 'node:test';

test('menu search and pagination keep long mobile catalogs short', () => {
    const template = readFileSync(new URL('../../resources/views/tenant/dashboard.blade.php', import.meta.url), 'utf8');
    const script = template.split('// Search and paginate compact menu rows, keeping only one editor expanded.')[1].split('const panelTitles')[0];
    function element() {
        return { value: '', hidden: false, disabled: false, textContent: '', events: {}, addEventListener(type, handler) { this.events[type] = handler; } };
    }
    const controls = Object.fromEntries(['menuSearch', 'menuPrev', 'menuNext', 'menuEmpty', 'menuPageLabel'].map(id => [id, element()]));
    const rows = Array.from({ length: 13 }, (_, index) => {
        const editor = { ...element(), open: false };
        return { ...element(), dataset: { search: index === 12 ? 'Teh Melati Minuman' : `Kopi ${index + 1} Minuman` }, querySelector: () => editor };
    });
    const context = { document: {
        querySelectorAll: selector => selector === '.menu-editor' ? rows.map(row => row.querySelector()) : rows,
        getElementById: id => controls[id],
    } };
    vm.runInNewContext(script, context);
    const visible = () => rows.filter(row => !row.hidden);
    assert.equal(visible().length, 5);
    assert.equal(controls.menuPrev.disabled, true);
    rows[0].querySelector().open = true;
    controls.menuNext.events.click();
    assert.equal(visible()[0], rows[5]);
    assert.equal(rows[0].querySelector().open, false);
    controls.menuNext.events.click();
    assert.equal(visible().length, 3);
    assert.equal(controls.menuNext.disabled, true);
    controls.menuSearch.value = ' TEH ';
    controls.menuSearch.events.input();
    assert.equal(visible().length, 1);
    assert.equal(visible()[0], rows[12]);
    assert.equal(controls.menuPrev.disabled, true);
    controls.menuSearch.value = 'tidak tersedia';
    controls.menuSearch.events.input();
    assert.equal(visible().length, 0);
    assert.equal(controls.menuEmpty.hidden, false);
    controls.menuSearch.value = '';
    controls.menuSearch.events.input();
    assert.equal(visible().length, 5);
    const [firstEditor, secondEditor] = rows.map(row => row.querySelector());
    firstEditor.open = true;
    secondEditor.open = true;
    secondEditor.events.toggle();
    assert.equal(firstEditor.open, false);
    assert.equal(secondEditor.open, true);
});
