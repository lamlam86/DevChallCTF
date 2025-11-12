#include <stdio.h>

check2 = 0;
check3  = 0;

void some_gadgets(void){
    asm("pop %rdi; ret;");
    asm("pop %rsi; pop %rbx; ret;");
}

void win(test1){
    if(test1 == 0x1337){
        check2 = 0xcafebabe;
    }
}

void draw(test2,test3){
    if(test2 == 0x7331 && test3 == 0x87654321 && check2 == 0xcafebabe){
        check3 = 0x12345678;
    }
}

void lose(test1) {
    const char *shell = "sh";
    if(test1==0xdeadbeef && check2 == 0xcafebabe && check3 == 0x12345678){
        system("/bin/echo FLAG: PIS{!!!!!!!!!!PWN!!!!!!!!!!}");
        system(shell);
    }
    else{
        system("/bin/echo FLAG: PIS{!!!!!!!!!!PWN!!!!!!!!!!}");
    }
}

int main() {
    char buf[16];
    printf("Just ret2win ez maybe ChatGPT can solve !!!!!\n");
    scanf("%256s", buf);   
    return 0;
}
