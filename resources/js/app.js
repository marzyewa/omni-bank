let currentCalculator = 'mortgage';

let annualRate = 9.6;

const mortgageTab = document.getElementById('mortgage-tab');

const autoTab = document.getElementById('auto-tab');

const consumerTab = document.getElementById('consumer-tab');

const calculatorTitle = document.getElementById('calculator-title');

const propertyLabel = document.getElementById('property-label');

const interestRate = document.getElementById('interest-rate');

const downPaymentGroup = document.getElementById('down-payment-group');

const calculateButton = document.getElementById('calculate-btn');
function setActiveTab(activeTab) {

    const tabs = [mortgageTab, autoTab, consumerTab];

    tabs.forEach(tab => {

        tab.classList.remove('bg-[#0E328B]', 'text-white');

        tab.classList.add('text-[#556BA1]');

    });

    activeTab.classList.remove('text-[#556BA1]');

    activeTab.classList.add('bg-[#0E328B]', 'text-white');

}

calculateButton.addEventListener('click', () => {

    const propertyPrice = Number(document.getElementById('property-price').value);

    const downPayment = Number(document.getElementById('down-payment').value);

    const loanYears = Number(document.getElementById('loan-years').value);

    // Сумма кредита
    let loanAmount;

    if (currentCalculator === 'consumer') {

        loanAmount = propertyPrice;

    } else {

        loanAmount = propertyPrice - downPayment;

    }

    // Ежемесячная ставка
    const monthlyRate = annualRate / 12 / 100;

    // Общая ставка
    const totalRate = Math.pow(1 + monthlyRate, loanYears * 12);

    // Ежемесячный платеж
    const monthlyPayment =
        loanAmount *
        monthlyRate *
        totalRate /
        (totalRate - 1);

    // Необходимый доход
    const requiredIncome = monthlyPayment * 2.5;

    // Вывод результатов
    document.getElementById('loan-amount').innerText =
        Math.round(loanAmount).toLocaleString('ru-RU') + ' ₽';

    document.getElementById('monthly-payment').innerText =
        Math.round(monthlyPayment).toLocaleString('ru-RU') + ' ₽';

    document.getElementById('required-income').innerText =
        Math.round(requiredIncome).toLocaleString('ru-RU') + ' ₽';

});

mortgageTab.addEventListener('click', () => {
    setActiveTab(mortgageTab);

    currentCalculator = 'mortgage';

    annualRate = 9.6;

    calculatorTitle.innerText = 'Ипотечный калькулятор';

    propertyLabel.innerText = 'Стоимость недвижимости';

    interestRate.innerText = '9.6%';

    downPaymentGroup.style.display = 'block';

});

autoTab.addEventListener('click', () => {
    setActiveTab(autoTab);

    currentCalculator = 'auto';

    annualRate = 3.5;

    calculatorTitle.innerText = 'Автокредит';

    propertyLabel.innerText = 'Стоимость автомобиля';

    interestRate.innerText = '3.5%';

    downPaymentGroup.style.display = 'block';

});

consumerTab.addEventListener('click', () => {
    setActiveTab(consumerTab);

    currentCalculator = 'consumer';

    annualRate = 14.5;

    calculatorTitle.innerText = 'Потребительский кредит';

    propertyLabel.innerText = 'Сумма кредита';

    interestRate.innerText = '14.5%';

    downPaymentGroup.style.display = 'none';

});