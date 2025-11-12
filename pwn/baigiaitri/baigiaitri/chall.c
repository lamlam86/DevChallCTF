#define _GNU_SOURCE
#include <stdio.h>
#include <unistd.h>
#include <string.h>
#include <sys/prctl.h>
#include <seccomp.h>

asm("jmp *%rcx");

#define _GNU_SOURCE
#include <stdio.h>
#include <stdlib.h>
#include <unistd.h>
#include <sys/prctl.h>
#include <seccomp.h>

static void T1(void) {

    if (prctl(PR_SET_NO_NEW_PRIVS, 1, 0, 0, 0) != 0) {
        perror("prctl");
        _exit(1);
    }

    scmp_filter_ctx ctx = seccomp_init(SCMP_ACT_ALLOW);
    if (!ctx) { perror("seccomp_init"); _exit(1); }

    int rc = 0;

    rc |= seccomp_rule_add(ctx, SCMP_ACT_KILL, SCMP_SYS(open), 0);
    rc |= seccomp_rule_add(ctx, SCMP_ACT_KILL, SCMP_SYS(creat), 0);     
    rc |= seccomp_rule_add(ctx, SCMP_ACT_KILL, SCMP_SYS(write), 0);  
    rc |= seccomp_rule_add(ctx, SCMP_ACT_KILL, SCMP_SYS(execve), 0);
    rc |= seccomp_rule_add(ctx, SCMP_ACT_KILL, SCMP_SYS(execveat), 0);  
    rc |= seccomp_rule_add(ctx, SCMP_ACT_KILL, SCMP_SYS(mprotect), 0);
    rc |= seccomp_rule_add(ctx, SCMP_ACT_KILL, SCMP_SYS(seccomp), 0); 
    rc |= seccomp_rule_add(ctx, SCMP_ACT_KILL, SCMP_SYS(dup), 0); 
    
    if (rc != 0) {
        fprintf(stderr, "seccomp_rule_add failed (rc=%d)\n", rc);
        seccomp_release(ctx);
        _exit(1);
    }

    if (seccomp_load(ctx) != 0) {
        perror("seccomp_load");
        seccomp_release(ctx);
        _exit(1);
    }

    seccomp_release(ctx);
}


int main(){
    T1();
    char KT[16];
    scanf("%32s",KT);
    asm volatile("leaq 0x8(%%rsp), %%rcx" : : : "rcx");
    return 0;
  
}

