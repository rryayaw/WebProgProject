// The 1-10 rating picker is a plain radio group (works without JS). This
// adds the "fill up to the chosen value" look, a hover preview and a word
// describing the score.
const WORDS = {
    1: 'Unplayable', 2: 'Awful', 3: 'Bad', 4: 'Weak', 5: 'Mixed',
    6: 'Decent', 7: 'Good', 8: 'Great', 9: 'Superb', 10: 'Masterpiece',
};

export function initRatingInputs() {
    document.querySelectorAll('[data-rating-input]').forEach((group) => {
        const inputs = [...group.querySelectorAll('input[type="radio"]')];
        const output = group.querySelector('[data-rating-output]');

        const paint = (value) => {
            inputs.forEach((input) => {
                input.closest('.gt-rate__opt').classList.toggle('is-filled', Number(input.value) <= value);
            });
        };
        const checkedValue = () => Number(inputs.find((input) => input.checked)?.value ?? 0);
        const describe = (value) => {
            if (output) output.textContent = value ? `${value}/10 · ${WORDS[value]}` : 'Pick a score';
        };

        group.classList.add('is-enhanced');
        paint(checkedValue());
        describe(checkedValue());

        inputs.forEach((input) => {
            const opt = input.closest('.gt-rate__opt');
            input.addEventListener('change', () => {
                paint(checkedValue());
                describe(checkedValue());
            });
            opt.addEventListener('mouseenter', () => {
                paint(Number(input.value));
                describe(Number(input.value));
            });
        });

        group.addEventListener('mouseleave', () => {
            paint(checkedValue());
            describe(checkedValue());
        });
    });
}
