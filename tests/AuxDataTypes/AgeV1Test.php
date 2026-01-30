<?php
declare(strict_types=1);
namespace FediE2EE\PKD\Extensions\Tests\AuxDataTypes;

use FediE2EE\PKD\Extensions\AuxDataTypes\AgeV1;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AgeV1::class)]
class AgeV1Test extends TestCase
{
    private AgeV1 $validator;

    protected function setUp(): void
    {
        $this->validator = new AgeV1;
    }

    public function testValidAgeKey(): void
    {
        // Valid age key with correct checksum
        $key = 'age1ql3z7hjy54pw3hyww5ayyfg7zqgvc7w3j2elw8zmrj2kg5sfn9aqmcac8p';
        $this->assertTrue($this->validator->isValid($key));
    }

    public function testAnotherValidAgeKey(): void
    {
        $key = 'age1lggyhqrw2nlhcxprm67z43rta597azn8gknawjehu9d9dl0jq3yqqvfafg';
        $this->assertTrue($this->validator->isValid($key));
    }

    public function testMissingAge1PrefixIsRejected(): void
    {
        $key = 'gde3ncmahlqxyhelr7hcjvc54wtp2nvsq33pru3f5dxnzxvu73sknmamu';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testWrongPrefixIsRejected(): void
    {
        $key = 'bc1qde3ncmahlqxyhelr7hcjvc54wtp2nvsq33pru';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testIncorrectLengthIsRejected(): void
    {
        $key = 'age1gde3ncmahlqxyhelr7hcjvc54wtp2nvsq33pru3f5dxnzxvu73';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testTooLongIsRejected(): void
    {
        $key = 'age1gde3ncmahlqxyhelr7hcjvc54wtp2nvsq33pru3f5dxnzxvu73sknmamuxxx';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testInvalidBech32CharacterIsRejected(): void
    {
        // Contains 'b' which is not valid in Bech32
        $key = 'age1bde3ncmahlqxyhelr7hcjvc54wtp2nvsq33pru3f5dxnzxvu73sknmamu';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testInvalidBech32CharacterOIsRejected(): void
    {
        // Contains 'o' which is not valid in Bech32
        $key = 'age1ode3ncmahlqxyhelr7hcjvc54wtp2nvsq33pru3f5dxnzxvu73sknmamu';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testInvalidBech32CharacterIIsRejected(): void
    {
        // Contains 'i' which is not valid in Bech32
        $key = 'age1ide3ncmahlqxyhelr7hcjvc54wtp2nvsq33pru3f5dxnzxvu73sknmamu';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testUppercaseIsRejected(): void
    {
        $key = 'age1GDE3NCMAHLQXYHELR7HCJVC54WTP2NVSQ33PRU3F5DXNZXVU73SKNMAMU';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testWhitespaceIsRejected(): void
    {
        $key = 'age1 gde3ncmahlqxyhelr7hcjvc54wtp2nvsq33pru3f5dxnzxvu73sknmamu';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testLeadingWhitespaceIsRejected(): void
    {
        $key = '  age1gde3ncmahlqxyhelr7hcjvc54wtp2nvsq33pru3f5dxnzxvu73sknmamu';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testTrailingWhitespaceIsRejected(): void
    {
        $key = 'age1gde3ncmahlqxyhelr7hcjvc54wtp2nvsq33pru3f5dxnzxvu73sknmamu  ';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testInvalidChecksumIsRejected(): void
    {
        // Valid format and characters, but invalid checksum
        $key = 'age1gde3ncmahlqxyhelr7hcjvc54wtp2nvsq33pru3f5dxnzxvu73sknmamz';
        $this->assertFalse($this->validator->isValid($key));
    }

    public function testEmptyStringIsRejected(): void
    {
        $this->assertFalse($this->validator->isValid(''));
    }

    // Post-quantum (MLKEM768-X25519) key tests

    public function testValidPostQuantumKey(): void
    {
        // Valid age1pq1 key generated with age-keygen -pq
        $key = 'age1pq1dl3g5yxr5ur9yrmk4yswdjf7cvee2a7v3kh6qwaxsu4pvjav29vq56vz'
            . 'nmwzps8eus8mdvahxr7zkch8r7xezx0l0vu99ypac73pp60t4e6fgxyp0dv7d3a'
            . '6c3sqk2ynrpp98f7q03heaed2vfyx98c40h4wpfgdvsxmyy54n5ykk0svhstek4'
            . 'sqcdpnwy9syxzczscz2642qmayq5ve6dremm4229tmwz7658yxmjwkva5y4s25r'
            . '9gqehv7032qwenveemh9jk2sr8vp2yjtw90twpfefx244x8q369z8htnwhpk6nv'
            . 'v22f8hfst9jtpaxak0pa4sw5a9e5z7jerhlmy0a90xpgy4kg3euxl6ptsanvks0'
            . 'xs6lx026dz33jtnnc36x3j8awjcwtugp7x2t400af335j8pd0p8f6d8y7ry3fgh'
            . 'vnq5yetrefw68dgvlcnd6g0tvfz7cf3ev0ca3jcds9rwruuaercma5jez0zsjkq'
            . 'cha7e50xx3j4gx2kfcey53zzvyexzpdccnh9xm5xe3fqsn666dz4ssnv7ppyr55'
            . '337k4vj0ypx8syreyevej2dsqds5qr4d762g9jjdpcykzgc8pfx24dg8astn9ep'
            . '60vmnmd03zldd5y4tpxwxac47z6y3ewjmytqs30lukzw4yxq2efuqgv82da7xzl'
            . 'k27gnyz7s43hyxr87ehwgcp3jh7dcn5ursgsfhaxsj9shgknwvvzkyj9z0v3kza'
            . 'fd2clwhkh8cnjyj4mzfj9me60r82zquct9y02e6j77da53f38xsgut3evhpddyc'
            . '87qm4w9cuc6sfwrg8tg8zwh55atnscecqmwpc3va4qwyawncqkf6jggemr7g3ge'
            . 'rnn07wa9whpvncnc54tl9vtqlg5tv4yrz6sjnyaqglceek8rs8w5z2f8n3p4rkf'
            . 'rsvzh3zu78xcfc0q579gvzz9m6uu53qg0mwcwwsz54x3ccsgzg5uavvftdtfuad'
            . '09dns24tzx292ym0xlhcdwtwfkylu7q2hv6ydwpju55eqz9jwj5hw6mffjy3qtm'
            . 'cw7sgm987guej6v4z7te2qcufp2vxarxsywwxrzya09fa5j854z4yzlu6vqknxm'
            . 'esge92fhnkqyuj224t8q665d2s7t4dd4xx5hwzzmp0j2mqu6fksem0rnvxapqvw'
            . 'k3rgcakpc5wvnkgrucda0lyq78m8rhp7974z9q6gg25plp9nsued6prk429gupe'
            . '2wxqswc8yg9234txqsyfxjpeww9qlxftgtdsl8zce9jdm4vnlzhg3pnnxe9c3l2'
            . 'zk4hkxgs64q3x3shja6ehwuc236glf9u0yh2g08w9pss8y3fscdyflyeu7wz9kv'
            . 'sssp9wpry40qqjya94wa8x0rrz3ya4p6kx7xye098gxsxc7xsza544vnfxdz693'
            . 'gu3r6fp2seqeafevl7qapv02mmcegk3t6v2ksrrfwg2jmtrmcjysm9vdtrjw25c'
            . 'za7psy8ypdsehm5ppr0zl62tvgwwwp9ydtvm6mr39flxzqusdzpglzalsu3c0qh'
            . '37cxkz0f0w3hv56rdcejfcnkdrss8dr6w7avas3f5auya7zccqt94w3wkpz2eks'
            . '9rcn3ml83ra8vxkl89sk0qu78jzar4zhyk25r0pqv2cx5gpq04d5cvk3tjtmt92'
            . 'dyckjzxgtmmpq8ac0eplxexfzwc57sfkd02snsqh4jfzrrst92as3pjsqjseaes'
            . 'ygey0zk3tlmlghvxf43srgueudmx2qhwfycyesh6gfdjyrgnfkvzch62l6kp88s'
            . 'jpzc0r48a9y34udtkvqlrfxa56esf9g4fuh6vvpllxltskam8p60axkgl25enmf'
            . '42n074lmrwrd65tx5mlv0ggguhkh9ardv4nw9pjus440593gzctx9t5gt05xztv'
            . 'g6wtkh';
        $this->assertTrue($this->validator->isValid($key));
    }

    public function testPostQuantumKeyWrongLengthIsRejected(): void
    {
        // Too short - missing characters at the end
        $key = 'age1pq1dl3g5yxr5ur9yrmk4yswdjf7cvee2a7v3kh6qwaxsu4pvjav29vq56vz'
            . 'nmwzps8eus8mdvahxr7zkch8r7xezx0l0vu99ypac73pp60t4e6fgxyp0dv7d3a'
            . '6c3sqk2ynrpp98f7q03heaed2vfyx98c40h4wpfgdvsxmyy54n5ykk0svhstek4';
        $this->assertFalse($this->validator->isValid($key));
        $this->assertSame('Incorrect post-quantum key length', $this->validator->getRejectionReason());
    }

    public function testPostQuantumKeyTooLongIsRejected(): void
    {
        // Valid key with extra characters
        $key = 'age1pq1dl3g5yxr5ur9yrmk4yswdjf7cvee2a7v3kh6qwaxsu4pvjav29vq56vz'
            . 'nmwzps8eus8mdvahxr7zkch8r7xezx0l0vu99ypac73pp60t4e6fgxyp0dv7d3a'
            . '6c3sqk2ynrpp98f7q03heaed2vfyx98c40h4wpfgdvsxmyy54n5ykk0svhstek4'
            . 'sqcdpnwy9syxzczscz2642qmayq5ve6dremm4229tmwz7658yxmjwkva5y4s25r'
            . '9gqehv7032qwenveemh9jk2sr8vp2yjtw90twpfefx244x8q369z8htnwhpk6nv'
            . 'v22f8hfst9jtpaxak0pa4sw5a9e5z7jerhlmy0a90xpgy4kg3euxl6ptsanvks0'
            . 'xs6lx026dz33jtnnc36x3j8awjcwtugp7x2t400af335j8pd0p8f6d8y7ry3fgh'
            . 'vnq5yetrefw68dgvlcnd6g0tvfz7cf3ev0ca3jcds9rwruuaercma5jez0zsjkq'
            . 'cha7e50xx3j4gx2kfcey53zzvyexzpdccnh9xm5xe3fqsn666dz4ssnv7ppyr55'
            . '337k4vj0ypx8syreyevej2dsqds5qr4d762g9jjdpcykzgc8pfx24dg8astn9ep'
            . '60vmnmd03zldd5y4tpxwxac47z6y3ewjmytqs30lukzw4yxq2efuqgv82da7xzl'
            . 'k27gnyz7s43hyxr87ehwgcp3jh7dcn5ursgsfhaxsj9shgknwvvzkyj9z0v3kza'
            . 'fd2clwhkh8cnjyj4mzfj9me60r82zquct9y02e6j77da53f38xsgut3evhpddyc'
            . '87qm4w9cuc6sfwrg8tg8zwh55atnscecqmwpc3va4qwyawncqkf6jggemr7g3ge'
            . 'rnn07wa9whpvncnc54tl9vtqlg5tv4yrz6sjnyaqglceek8rs8w5z2f8n3p4rkf'
            . 'rsvzh3zu78xcfc0q579gvzz9m6uu53qg0mwcwwsz54x3ccsgzg5uavvftdtfuad'
            . '09dns24tzx292ym0xlhcdwtwfkylu7q2hv6ydwpju55eqz9jwj5hw6mffjy3qtm'
            . 'cw7sgm987guej6v4z7te2qcufp2vxarxsywwxrzya09fa5j854z4yzlu6vqknxm'
            . 'esge92fhnkqyuj224t8q665d2s7t4dd4xx5hwzzmp0j2mqu6fksem0rnvxapqvw'
            . 'k3rgcakpc5wvnkgrucda0lyq78m8rhp7974z9q6gg25plp9nsued6prk429gupe'
            . '2wxqswc8yg9234txqsyfxjpeww9qlxftgtdsl8zce9jdm4vnlzhg3pnnxe9c3l2'
            . 'zk4hkxgs64q3x3shja6ehwuc236glf9u0yh2g08w9pss8y3fscdyflyeu7wz9kv'
            . 'sssp9wpry40qqjya94wa8x0rrz3ya4p6kx7xye098gxsxc7xsza544vnfxdz693'
            . 'gu3r6fp2seqeafevl7qapv02mmcegk3t6v2ksrrfwg2jmtrmcjysm9vdtrjw25c'
            . 'za7psy8ypdsehm5ppr0zl62tvgwwwp9ydtvm6mr39flxzqusdzpglzalsu3c0qh'
            . '37cxkz0f0w3hv56rdcejfcnkdrss8dr6w7avas3f5auya7zccqt94w3wkpz2eks'
            . '9rcn3ml83ra8vxkl89sk0qu78jzar4zhyk25r0pqv2cx5gpq04d5cvk3tjtmt92'
            . 'dyckjzxgtmmpq8ac0eplxexfzwc57sfkd02snsqh4jfzrrst92as3pjsqjseaes'
            . 'ygey0zk3tlmlghvxf43srgueudmx2qhwfycyesh6gfdjyrgnfkvzch62l6kp88s'
            . 'jpzc0r48a9y34udtkvqlrfxa56esf9g4fuh6vvpllxltskam8p60axkgl25enmf'
            . '42n074lmrwrd65tx5mlv0ggguhkh9ardv4nw9pjus440593gzctx9t5gt05xztv'
            . 'g6wtkhxxx';
        $this->assertFalse($this->validator->isValid($key));
        $this->assertSame('Incorrect post-quantum key length', $this->validator->getRejectionReason());
    }

    public function testPostQuantumKeyInvalidChecksumIsRejected(): void
    {
        // Valid format but modified last character to break checksum
        $key = 'age1pq1dl3g5yxr5ur9yrmk4yswdjf7cvee2a7v3kh6qwaxsu4pvjav29vq56vz'
            . 'nmwzps8eus8mdvahxr7zkch8r7xezx0l0vu99ypac73pp60t4e6fgxyp0dv7d3a'
            . '6c3sqk2ynrpp98f7q03heaed2vfyx98c40h4wpfgdvsxmyy54n5ykk0svhstek4'
            . 'sqcdpnwy9syxzczscz2642qmayq5ve6dremm4229tmwz7658yxmjwkva5y4s25r'
            . '9gqehv7032qwenveemh9jk2sr8vp2yjtw90twpfefx244x8q369z8htnwhpk6nv'
            . 'v22f8hfst9jtpaxak0pa4sw5a9e5z7jerhlmy0a90xpgy4kg3euxl6ptsanvks0'
            . 'xs6lx026dz33jtnnc36x3j8awjcwtugp7x2t400af335j8pd0p8f6d8y7ry3fgh'
            . 'vnq5yetrefw68dgvlcnd6g0tvfz7cf3ev0ca3jcds9rwruuaercma5jez0zsjkq'
            . 'cha7e50xx3j4gx2kfcey53zzvyexzpdccnh9xm5xe3fqsn666dz4ssnv7ppyr55'
            . '337k4vj0ypx8syreyevej2dsqds5qr4d762g9jjdpcykzgc8pfx24dg8astn9ep'
            . '60vmnmd03zldd5y4tpxwxac47z6y3ewjmytqs30lukzw4yxq2efuqgv82da7xzl'
            . 'k27gnyz7s43hyxr87ehwgcp3jh7dcn5ursgsfhaxsj9shgknwvvzkyj9z0v3kza'
            . 'fd2clwhkh8cnjyj4mzfj9me60r82zquct9y02e6j77da53f38xsgut3evhpddyc'
            . '87qm4w9cuc6sfwrg8tg8zwh55atnscecqmwpc3va4qwyawncqkf6jggemr7g3ge'
            . 'rnn07wa9whpvncnc54tl9vtqlg5tv4yrz6sjnyaqglceek8rs8w5z2f8n3p4rkf'
            . 'rsvzh3zu78xcfc0q579gvzz9m6uu53qg0mwcwwsz54x3ccsgzg5uavvftdtfuad'
            . '09dns24tzx292ym0xlhcdwtwfkylu7q2hv6ydwpju55eqz9jwj5hw6mffjy3qtm'
            . 'cw7sgm987guej6v4z7te2qcufp2vxarxsywwxrzya09fa5j854z4yzlu6vqknxm'
            . 'esge92fhnkqyuj224t8q665d2s7t4dd4xx5hwzzmp0j2mqu6fksem0rnvxapqvw'
            . 'k3rgcakpc5wvnkgrucda0lyq78m8rhp7974z9q6gg25plp9nsued6prk429gupe'
            . '2wxqswc8yg9234txqsyfxjpeww9qlxftgtdsl8zce9jdm4vnlzhg3pnnxe9c3l2'
            . 'zk4hkxgs64q3x3shja6ehwuc236glf9u0yh2g08w9pss8y3fscdyflyeu7wz9kv'
            . 'sssp9wpry40qqjya94wa8x0rrz3ya4p6kx7xye098gxsxc7xsza544vnfxdz693'
            . 'gu3r6fp2seqeafevl7qapv02mmcegk3t6v2ksrrfwg2jmtrmcjysm9vdtrjw25c'
            . 'za7psy8ypdsehm5ppr0zl62tvgwwwp9ydtvm6mr39flxzqusdzpglzalsu3c0qh'
            . '37cxkz0f0w3hv56rdcejfcnkdrss8dr6w7avas3f5auya7zccqt94w3wkpz2eks'
            . '9rcn3ml83ra8vxkl89sk0qu78jzar4zhyk25r0pqv2cx5gpq04d5cvk3tjtmt92'
            . 'dyckjzxgtmmpq8ac0eplxexfzwc57sfkd02snsqh4jfzrrst92as3pjsqjseaes'
            . 'ygey0zk3tlmlghvxf43srgueudmx2qhwfycyesh6gfdjyrgnfkvzch62l6kp88s'
            . 'jpzc0r48a9y34udtkvqlrfxa56esf9g4fuh6vvpllxltskam8p60axkgl25enmf'
            . '42n074lmrwrd65tx5mlv0ggguhkh9ardv4nw9pjus440593gzctx9t5gt05xztv'
            . 'g6wtkz';
        $this->assertFalse($this->validator->isValid($key));
        $this->assertSame('invalid bech32 checksum', $this->validator->getRejectionReason());
    }
}
