import { CountUp } from '../js/countUp.js';

const $counter_1 = new CountUp('counter-1', 56841);
if (!$counter_1.error) $counter_1.start();

const $counter_2 = new CountUp('counter-2', 561);
if (!$counter_2.error) $counter_2.start();

const $counter_3 = new CountUp('counter-3', 3187);
if (!$counter_3.error) $counter_3.start();

const $counter_4 = new CountUp('counter-4', 771);
if (!$counter_4.error) $counter_4.start();