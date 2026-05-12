<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>ОМНИ-БАНК</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-black overflow-x-hidden">

    <section class="relative max-w-[1440px] min-h-screen mx-auto px-10 pt-10 lg:px-16 bg-[#EEF3FF] overflow-hidden">

        <!-- Монетки -->
        <img 
            src="/images/coins.png" 
            alt="Монетки"
            class="absolute top-0 right-0 hidden lg:block z-0 pointer-events-none"
        >

        <!-- Лого -->
        <div class="relative z-10 ml-20">

            <h1 class="font-['Jost'] font-semibold text-[48px] text-[#0E328B] leading-none">
                Омни-банк
            </h1>

            <p class="font-['Jost'] font-normal text-[18px] text-[#556BA1] ml-2">
                Прозрачные финансовые решения
            </p>

        </div>

        <div class="mt-20 ml-24">

    <h2 class="font-['Montserrat'] font-medium text-[24px] text-[#0E328B]">
        Онлайн-калькулятор
    </h2>

</div>

<div class="mt-10 flex justify-center relative z-10">

    <div class="flex items-center bg-white rounded-[10px] shadow-[0_4px_12px_rgba(14,50,139,0.55)] w-fit relative z-10">

        <!-- Активная -->
        <button id="mortgage-tab" class="bg-[#0E328B] text-white font-['Montserrat'] text-[22px] px-6 py-3 rounded-[10px] transition-all duration-300 ease-in-out cursor-pointer">
            Ипотека
        </button>

        <!-- Неактивные -->
        <button id="auto-tab" class="text-[#556BA1] font-['Montserrat'] text-[22px] px-6 py-3 rounded-[10px] transition-all duration-300 ease-in-out cursor-pointer">
            Автокредит
        </button>

        <button id="consumer-tab" class="text-[#556BA1] font-['Montserrat'] text-[22px] px-6 py-3 rounded-[10px] transition-all duration-300 ease-in-out cursor-pointer">
            Потребительский
        </button>

    </div>

</div>

<div class="mt-6 flex justify-center">

    <div class="w-full max-w-[600px] bg-white rounded-[10px] shadow-[0_6px_20px_rgba(14,50,139,0.20)] p-8">

        <!-- Заголовок -->
        <h2 id="calculator-title" class="font-['Jost'] text-[32px] text-[#0E328B] font-semibold">
            Ипотечный калькулятор
        </h2>

        <!-- Ставка -->
        <div class="mt-6">

            <label class="block font-['Montserrat'] text-[18px] text-[#556BA1] mb-2">
                Процентная ставка
            </label>

            <div id="interest-rate" class="w-full rounded-[10px] border border-[#D6DFF2] bg-[#F5F8FF] px-4 py-3 text-[#0E328B] font-['Montserrat'] text-[18px]">
                9.6%
            </div>

        </div>

        <!-- Стоимость -->
        <div class="mt-5">

            <label id="property-label" class="block font-['Montserrat'] text-[18px] text-[#556BA1] mb-2">
                Стоимость недвижимости
            </label>

            <input
                id="property-price"
                type="number"
                placeholder="2 000 000"
                class="w-full rounded-[10px] border border-[#D6DFF2] px-4 py-3 text-[#0E328B] font-['Montserrat'] text-[18px] outline-none focus:border-[#0E328B]"
            >

        </div>

        <!-- Первоначальный взнос -->
        <div id="down-payment-group" class="mt-5">

            <label class="block font-['Montserrat'] text-[18px] text-[#556BA1] mb-2">
                Первоначальный взнос
            </label>

            <input
                id="down-payment"
                type="number"
                placeholder="500 000"
                class="w-full rounded-[10px] border border-[#D6DFF2] px-4 py-3 text-[#0E328B] font-['Montserrat'] text-[18px] outline-none focus:border-[#0E328B]"
            >

        </div>

        <!-- Срок -->
        <div class="mt-5">

            <label class="block font-['Montserrat'] text-[18px] text-[#556BA1] mb-2">
                Срок кредита (лет)
            </label>

            <input
                id="loan-years"
                type="number"
                placeholder="20"
                class="w-full rounded-[10px] border border-[#D6DFF2] px-4 py-3 text-[#0E328B] font-['Montserrat'] text-[18px] outline-none focus:border-[#0E328B]"
            >

        </div>

        <!-- Кнопка -->
        <button id="calculate-btn"
            class="mt-8 w-full rounded-[10px] bg-[#0E328B] py-4 text-white font-['Montserrat'] text-[20px] transition hover:opacity-90"
        >
            Рассчитать
        </button>

        <!-- Результаты -->
        <div class="mt-8 rounded-[10px] bg-[#F5F8FF] p-6">

            <div class="flex items-center justify-between">
                <span class="font-['Montserrat'] text-[18px] text-[#556BA1]">
                    Сумма кредита
                </span>

                <span id="loan-amount" class="font-['Jost'] text-[28px] text-[#0E328B] font-semibold">
                    1 500 000 ₽
                </span>
            </div>

            <div class="mt-5 flex items-center justify-between">
                <span class="font-['Montserrat'] text-[18px] text-[#556BA1]">
                    Ежемесячный платеж
                </span>

                <span id="monthly-payment" class="font-['Jost'] text-[28px] text-[#0E328B] font-semibold">
                    14 080 ₽
                </span>
            </div>

            <div class="mt-5 flex items-center justify-between">
                <span class="font-['Montserrat'] text-[18px] text-[#556BA1]">
                    Необходимый доход
                </span>

                <span id="required-income" class="font-['Jost'] text-[28px] text-[#0E328B] font-semibold">
                    35 200 ₽
                </span>
            </div>

        </div>

    </div>

</div>

    </section>

</body>
</html>