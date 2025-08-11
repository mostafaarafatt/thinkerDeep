<?php

$config = [
    'host' => 'localhost',
    'username' => 'root',
];

/**
 * @param array<int, array{host: string, username?: string}> $configs
 * @return void
 */
function printConfig(array $configs): void
{
    foreach ($configs as $config) {
        echo $config['host'];
        if (isset($config['username']))
            echo $config['username'];
    }

}

printConfig([$config]);


readonly class Invoice
{
    public function __construct(
        public \App\Money $amount,
        public string     $recipient
    )
    {
    }
}

readonly class Recipient
{
    public function __construct(
        public string $name
    )
    {
    }
}


$invoices = [
    new Invoice(\App\Money::fromMajor(100), 'Mostafa'),
    new Invoice(\App\Money::fromMajor(200), 'Arafat'),
    new Invoice(\App\Money::fromMajor(300), 'Amin'),
];

$recipients = [
    new Recipient('Mostafa'),
    new Recipient('Arafat')
];

//function emailInvoice(array $invoices): void
//{
//    foreach ($invoices as $invoice) {
//        echo "sending amount {$invoice->amount} to {$invoice->recipient}";
//    }
//}
//
//emailInvoice($invoices);

/**
 * @template T
 */
class Collection
{

    /**
     * @param array<T> $items
     */
    public function __construct(private readonly array $items = [])
    {
    }

    /**
     * @return array<T>
     */
    public function all(): array
    {
        return $this->items;
    }

    /**
     * @template U
     * @param callable(T): U $callback
     * @return Collection<U>
     */
    public function map(callable $callback)
    {
        return new Collection(array_map($callback, $this->items));
    }


}

