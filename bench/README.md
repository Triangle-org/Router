# Router dispatch benchmark / Бенчмарк маршрутизации

## English

Run the opt-in smoke benchmark from the component root:

```sh
php bench/router-dispatch.php
php bench/router-dispatch.php --iterations=200000 --warmup=20000
```

It registers a deterministic table of 502 routes, warms up dispatch, then checks each result while measuring elapsed time and operations per second. The workload covers early/late static matches, a named parameter, a missing path, and a disallowed method. Results are diagnostic and have no machine-dependent pass threshold. PHP and host load affect throughput.

## Русский

Запустите opt-in smoke-бенчмарк из корня компонента:

```sh
php bench/router-dispatch.php
php bench/router-dispatch.php --iterations=200000 --warmup=20000
```

Скрипт регистрирует детерминированную таблицу из 502 маршрутов, прогревает dispatch и затем проверяет каждый результат во время замера времени и операций в секунду. Набор включает раннее и позднее совпадение статического пути, именованный параметр, отсутствующий путь и запрещённый HTTP-метод. Результаты служат для наблюдения и не имеют зависящего от машины порога прохождения; на скорость влияют PHP и нагрузка системы.
