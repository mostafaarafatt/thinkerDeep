<?php

test('that true is true', function () {
    expect(true)->toBeTrue();
});

test('bonus pto kicks in at 12 month worked', function (){
   $pto = (new \App\Services\PtoService())->calculatePto(12);

   $this->assertEquals(20, $pto);
});
